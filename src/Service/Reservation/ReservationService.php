<?php
declare(strict_types=1);

namespace App\Service\Reservation;

use App\Entity\{Work,User,Library,Reservation,Copy,Transfer};
use Doctrine\ORM\EntityManagerInterface;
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
        if (!$member->getActive() || !$member->getSubscription()) {
            throw new DomainException('Adhésion invalide.');
        }
        $existing=$this->em->getRepository(Reservation::class)->createQueryBuilder('r')
            ->where('r.work = :w AND r.member = :u')
            ->andWhere('r.status IN (:statuses)')
            ->setParameter('w',$work)->setParameter('u',$member)
            ->setParameter('statuses',['waiting','ready','in_transit'])
            ->setMaxResults(1)->getQuery()->getOneOrNullResult();
        if ($existing) { throw new DomainException('Une réservation est déjà active pour cette œuvre.'); }
        $reservation=(new Reservation())->setWork($work)->setMember($member)->setPickupLibrary($pickup)
            ->setCreatedAt($now??new \DateTimeImmutable())->setStatus('waiting');
        $this->em->persist($reservation);
        $this->em->flush();
        return $reservation;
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
            $transfer=(new Transfer())->setCopy($copy)->setOrigin($copy->getLibrary())
                ->setDestination($first->getPickupLibrary())->setRequestedAt($now)->setStatus('pending');
            $this->em->persist($transfer);
        }
        return $first;
    }

    public function cancel(int $reservationId,User $member): void
    {
        $this->em->wrapInTransaction(function () use ($reservationId,$member): void {
            $reservation=$this->em->getRepository(Reservation::class)->find($reservationId);
            if (!$reservation || $reservation->getMember()?->getId() !== $member->getId()) {
                throw new DomainException('Réservation introuvable.');
            }
            if (!in_array($reservation->getStatus(),['waiting','ready'],true)) {
                throw new DomainException('Réservation non annulable.');
            }
            $copy=$reservation->getCopy();
            $reservation->setStatus('cancelled');
            if ($copy && $reservation->getStatus()!=='in_transit') {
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
