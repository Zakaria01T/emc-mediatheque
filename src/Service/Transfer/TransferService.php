<?php
declare(strict_types=1);

namespace App\Service\Transfer;

use App\Entity\{Transfer,Reservation};
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\LockMode;
use DomainException;

final class TransferService
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function complete(int $transferId,?\DateTimeImmutable $now=null): Transfer
    {
        $now ??= new \DateTimeImmutable();
        return $this->em->wrapInTransaction(function () use ($transferId,$now): Transfer {
            $transfer=$this->em->find(Transfer::class,$transferId,LockMode::PESSIMISTIC_WRITE);
            if (!$transfer || $transfer->getStatus()!=='pending') {
                throw new DomainException('Transfert introuvable ou déjà terminé.');
            }
            $copy=$transfer->getCopy();
            $this->em->lock($copy,LockMode::PESSIMISTIC_WRITE);
            $copy->setLibrary($transfer->getDestination());
            $transfer->setStatus('completed')->setCompletedAt($now);
            $reservation=$this->em->getRepository(Reservation::class)->findOneBy(['copy'=>$copy,'status'=>'in_transit']);
            if ($reservation) {
                $reservation->setStatus('ready')->setReadyUntil($now->modify('+72 hours'));
                $copy->setStatus('reserved');
            } else {
                $copy->setStatus('available');
            }
            return $transfer;
        });
    }
}
