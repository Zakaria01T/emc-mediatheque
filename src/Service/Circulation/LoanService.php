<?php
declare(strict_types=1);

namespace App\Service\Circulation;

use App\Entity\{Copy,Loan,Reservation,Penalty,User};
use App\Service\Reservation\ReservationService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\LockMode;
use DomainException;

final class LoanService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ReservationService $reservations,
    ) {}

    public function borrow(int $copyId, User $member, ?\DateTimeImmutable $now = null): Loan
    {
        $now ??= new \DateTimeImmutable();
        return $this->em->wrapInTransaction(function () use ($copyId, $member, $now): Loan {
            $copy = $this->em->find(Copy::class, $copyId, LockMode::PESSIMISTIC_WRITE);
            if (!$copy) { throw new DomainException('Exemplaire introuvable.'); }
            $member = $this->em->find(User::class, $member->getId(), LockMode::PESSIMISTIC_WRITE);
            if (!$member || !$member->getActive() || !$member->getSubscription()) { throw new DomainException('Abonnement inactif ou manquant.'); }
            $plan=$member->getSubscription();
            $count=$this->em->getRepository(Loan::class)->count(['member'=>$member,'status'=>'active']);
            if ($count >= $plan->getMaxLoans()) { throw new DomainException('Quota de prêts atteint.'); }

            $work=$copy->getEdition()?->getWork();
            if (!$work) { throw new DomainException('Édition non valide.'); }
            $queue=$this->reservations->firstWaiting($work);
            $ready=$this->em->getRepository(Reservation::class)->findOneBy(['copy'=>$copy,'status'=>'ready']);
            if ($ready && ($ready->getReadyUntil() < $now || $ready->getMember()?->getId() !== $member->getId())) {
                throw new DomainException('Exemplaire réservé pour un autre adhérent ou réservation expirée.');
            }
            if (!$ready && $queue && $queue->getMember()?->getId() !== $member->getId()) {
                throw new DomainException('Un autre adhérent est prioritaire dans la file de réservation.');
            }
            if (!in_array($copy->getStatus(), ['available','reserved'], true) || ($copy->getStatus()==='reserved' && !$ready)) {
                throw new DomainException('Exemplaire indisponible.');
            }
            $loan=(new Loan())->setCopy($copy)->setMember($member)->setBorrowedAt($now)
                ->setDueAt($now->modify('+'.$plan->getLoanDays().' days'))
                ->setRenewalCount(0)->setStatus('active');
            $copy->setStatus('borrowed');
            if ($ready) { $ready->setStatus('fulfilled'); }
            elseif ($queue) { $queue->setStatus('fulfilled'); }
            $this->em->persist($loan);
            return $loan;
        });
    }

    public function giveBack(int $loanId, ?\DateTimeImmutable $now = null): ?Penalty
    {
        $now ??= new \DateTimeImmutable();
        return $this->em->wrapInTransaction(function () use ($loanId, $now): ?Penalty {
            $loan=$this->em->find(Loan::class,$loanId,LockMode::PESSIMISTIC_WRITE);
            if (!$loan || $loan->getStatus()!=='active') { throw new DomainException('Prêt non actif.'); }
            $copy=$loan->getCopy();
            $this->em->lock($copy,LockMode::PESSIMISTIC_WRITE);
            $loan->setStatus('returned')->setReturnedAt($now);
            $copy->setStatus('available');
            $fine=null;
            if ($now > $loan->getDueAt()) {
                $lateDays=(int) ceil(($now->getTimestamp()-$loan->getDueAt()->getTimestamp()) / 86400);
                $amount=$lateDays * ($loan->getMember()?->getSubscription()?->getFinePerDay() ?? 0);
                if ($amount > 0) {
                    $fine=(new Penalty())->setLoan($loan)->setMember($loan->getMember())
                        ->setAmountCents($amount)->setReason('late')->setStatus('unpaid')->setCreatedAt($now);
                    $this->em->persist($fine);
                }
            }
            $this->reservations->assignReturnedCopy($copy,$now);
            return $fine;
        });
    }

    public function renew(int $loanId): Loan
    {
        return $this->em->wrapInTransaction(function () use ($loanId): Loan {
            $loan=$this->em->find(Loan::class,$loanId,LockMode::PESSIMISTIC_WRITE);
            if (!$loan || $loan->getStatus()!=='active') { throw new DomainException('Prêt non actif.'); }
            $plan=$loan->getMember()?->getSubscription();
            if (!$plan || $loan->getRenewalCount()>=$plan->getMaxRenewals()) {
                throw new DomainException('Nombre maximal de prolongations atteint.');
            }
            $activeReservations=$this->em->getRepository(Reservation::class)->createQueryBuilder('r')
                ->select('COUNT(r.id)')->where('r.work = :work')->andWhere('r.status IN (:statuses)')
                ->setParameter('work',$loan->getCopy()->getEdition()->getWork())
                ->setParameter('statuses',['waiting','ready','in_transit'])->getQuery()->getSingleScalarResult();
            if ((int)$activeReservations > 0) {
                throw new DomainException('Prolongation refusée : un adhérent attend cette œuvre.');
            }
            $loan->setRenewalCount($loan->getRenewalCount()+1)
                ->setDueAt($loan->getDueAt()->modify('+'.$plan->getLoanDays().' days'));
            return $loan;
        });
    }

    public function reportLost(int $loanId, int $replacementCents = 2500): Penalty
    {
        return $this->closeWithDamage($loanId,'lost',$replacementCents);
    }

    public function reportDamaged(int $loanId, int $damageCents = 1000): Penalty
    {
        return $this->closeWithDamage($loanId,'damaged',$damageCents);
    }

    private function closeWithDamage(int $loanId,string $reason,int $amountCents): Penalty
    {
        if ($amountCents<0) { throw new DomainException('Le montant doit être positif.'); }
        return $this->em->wrapInTransaction(function () use ($loanId,$reason,$amountCents): Penalty {
            $loan=$this->em->find(Loan::class,$loanId,LockMode::PESSIMISTIC_WRITE);
            if (!$loan || $loan->getStatus()!=='active') { throw new DomainException('Prêt non actif.'); }
            $copy=$loan->getCopy();
            $this->em->lock($copy,LockMode::PESSIMISTIC_WRITE);
            $copy->setStatus($reason)->setCondition($reason);
            $loan->setStatus($reason)->setReturnedAt(new \DateTimeImmutable());
            $penalty=(new Penalty())->setLoan($loan)->setMember($loan->getMember())
                ->setAmountCents($amountCents)->setReason($reason)->setStatus('unpaid')->setCreatedAt(new \DateTimeImmutable());
            $this->em->persist($penalty);
            return $penalty;
        });
    }
}
