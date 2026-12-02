<?php
declare(strict_types=1);

namespace App\Service\Reservation;

use App\Entity\{Work,User,Library,Reservation,Copy,Transfer};
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\LockMode;
use DomainException;

final class ReservationService
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function firstWaiting(Work $work): ?Reservation
    {
        return $this->em->getRepository(Reservation::class)->createQueryBuilder('r')
            ->andWhere('r.work = :work')->andWhere('r.status = :status')
            ->setParameter('work',$work)->setParameter('status','waiting')
            ->orderBy('r.createdAt','ASC')->addOrderBy('r.id','ASC')
            ->setMaxResults(1)->getQuery()->getOneOrNullResult();
    }

    public function reserve(Work $work,User $member,Library $pickup,?\DateTimeImmutable $now=null): Reservation
    {
        $now ??= new \DateTimeImmutable();
        return $this->em->wrapInTransaction(function () use ($work,$member,$pickup,$now): Reservation {
            $work=$this->em->find(Work::class,$work->getId(),LockMode::PESSIMISTIC_WRITE);
            $member=$this->em->find(User::class,$member->getId(),LockMode::PESSIMISTIC_WRITE);
            $pickup=$this->em->find(Library::class,$pickup->getId());
            if (!$work || !$member || !$member->getActive() || !$member->getSubscription() || !$pickup) {
                throw new DomainException('Adhésion ou médiathèque invalide.');
            }
            $existing=$this->em->getRepository(Reservation::class)->createQueryBuilder('r')
                ->where('r.work = :w AND r.member = :u')
                ->andWhere('r.status IN (:statuses)')
                ->setParameter('w',$work)->setParameter('u',$member)
                ->setParameter('statuses',['waiting','ready','in_transit'])
                ->setMaxResults(1)->getQuery()->getOneOrNullResult();
            if ($existing) { throw new DomainException('Une réservation est déjà active pour cette œuvre.'); }

            $reservation=(new Reservation())->setWork($work)->setMember($member)->setPickupLibrary($pickup)
                ->setCreatedAt($now)->setStatus('waiting');
            $this->em->persist($reservation);

            // Serve an already available copy immediately instead of waiting for an unrelated future return.
            $copy=$this->em->createQueryBuilder()->select('c')->from(Copy::class,'c')
                ->join('c.edition','e')->where('e.work = :work')->andWhere('c.status = :available')
                ->andWhere('c.library = :pickup')->setParameter('work',$work)
                ->setParameter('available','available')->setParameter('pickup',$pickup)
                ->orderBy('c.id','ASC')->setMaxResults(1)->getQuery()
                ->setLockMode(LockMode::PESSIMISTIC_WRITE)->getOneOrNullResult();

            if (!$copy) {
                $copy=$this->em->createQueryBuilder()->select('c')->from(Copy::class,'c')
                    ->join('c.edition','e')->where('e.work = :work')->andWhere('c.status = :available')
                    ->andWhere('c.library != :pickup')->setParameter('work',$work)
                    ->setParameter('available','available')->setParameter('pickup',$pickup)
                    ->orderBy('c.id','ASC')->setMaxResults(1)->getQuery()
                    ->setLockMode(LockMode::PESSIMISTIC_WRITE)->getOneOrNullResult();
            }

            if ($copy) {
                $reservation->setCopy($copy);
                if ($copy->getLibrary()?->getId()===$pickup->getId()) {
                    $reservation->setStatus('ready')->setReadyUntil($now->modify('+72 hours'));
                    $copy->setStatus('reserved');
                } else {
                    $reservation->setStatus('in_transit');
                    $copy->setStatus('transfer');
                    $this->em->persist((new Transfer())->setCopy($copy)
                        ->setOrigin($copy->getLibrary())->setDestination($pickup)
                        ->setRequestedAt($now)->setStatus('pending'));
                }
            }
            return $reservation;
        });
    }

    /** Called within the parent loan return transaction. */
    public function assignReturnedCopy(Copy $copy,\DateTimeImmutable $now): ?Reservation
    {
        $work=$copy->getEdition()?->getWork();
        if (!$work) { throw new DomainException('Exemplaire sans œuvre.'); }
        $first=$this->firstWaiting($work);
        if (!$first) { return null; }
        $first->setCopy($copy);
        if ($first->getPickupLibrary()?->getId() === $copy->getLibrary()?->getId()) {
            $first->setStatus('ready')->setReadyUntil($now->modify('+72 hours'));
            $copy->setStatus('reserved');
        } else {
            $first->setStatus('in_transit');
            $copy->setStatus('transfer');
            $this->em->persist((new Transfer())->setCopy($copy)->setOrigin($copy->getLibrary())
                ->setDestination($first->getPickupLibrary())->setRequestedAt($now)->setStatus('pending'));
        }
        return $first;
    }

    public function cancel(int $reservationId,User $member): void
    {
        $this->em->wrapInTransaction(function () use ($reservationId,$member): void {
            $reservation=$this->em->find(Reservation::class,$reservationId,LockMode::PESSIMISTIC_WRITE);
            if (!$reservation || $reservation->getMember()?->getId() !== $member->getId()) {
                throw new DomainException('Réservation introuvable.');
            }
            if (!in_array($reservation->getStatus(),['waiting','ready'],true)) {
                throw new DomainException('Réservation non annulable.');
            }
            $copy=$reservation->getCopy();
            $reservation->setStatus('cancelled');
            if ($copy) {
                $copy->setStatus('available');
                $this->assignReturnedCopy($copy,new \DateTimeImmutable());
            }
        });
    }

    public function expireReady(\DateTimeImmutable $now): int
    {
        return $this->em->wrapInTransaction(function () use ($now): int {
            $expired=$this->em->getRepository(Reservation::class)->createQueryBuilder('r')
                ->where('r.status = :ready AND r.readyUntil < :now')
                ->setParameter('ready','ready')->setParameter('now',$now)
                ->getQuery()->getResult();
            foreach($expired as $reservation) {
                $copy=$reservation->getCopy();
                $reservation->setStatus('expired');
                if ($copy) { $copy->setStatus('available'); $this->assignReturnedCopy($copy,$now); }
            }
            return count($expired);
        });
    }
}
