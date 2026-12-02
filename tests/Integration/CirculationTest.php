<?php
declare(strict_types=1);

namespace App\Tests\Integration;

use App\Entity\{Copy,Edition,Library,Loan,Reservation,Subscription,Transfer,User,Work};
use App\Service\Circulation\LoanService;
use App\Service\Reservation\ReservationService;
use App\Service\Transfer\TransferService;
use Doctrine\ORM\EntityManagerInterface;
use DomainException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class CirculationTest extends KernelTestCase
{
    private EntityManagerInterface $em;
    private LoanService $loans;
    private ReservationService $reservations;
    private TransferService $transfers;
    private Library $siteA;
    private Library $siteB;
    private User $member;
    private User $other;
    private Copy $copy;
    private Copy $copy2;
    private Work $work;

    protected function setUp(): void
    {
        self::bootKernel();
        $container=static::getContainer();
        $this->em=$container->get(EntityManagerInterface::class);
        $connection=$this->em->getConnection();
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS=0');
        foreach($this->em->getMetadataFactory()->getAllMetadata() as $metadata) {
            $connection->executeStatement('TRUNCATE TABLE '.$connection->quoteIdentifier($metadata->getTableName()));
        }
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS=1');
        $this->loans=$container->get(LoanService::class);
        $this->reservations=$container->get(ReservationService::class);
        $this->transfers=$container->get(TransferService::class);
        $this->siteA=(new Library())->setName('Centre')->setAddress('Rue A')->setCity('Agadir');
        $this->siteB=(new Library())->setName('Sud')->setAddress('Rue B')->setCity('Agadir');
        $plan=(new Subscription())->setName('Classique')->setMaxLoans(1)->setLoanDays(7)->setFinePerDay(100)->setMaxRenewals(1);
        $this->member=(new User())->setEmail('member@test.local')->setFullName('Member')->setPassword('test-only')->setRoles(['ROLE_MEMBER'])->setSubscription($plan)->setHomeLibrary($this->siteA)->setActive(true);
        $this->other=(new User())->setEmail('other@test.local')->setFullName('Other')->setPassword('test-only')->setRoles(['ROLE_MEMBER'])->setSubscription($plan)->setHomeLibrary($this->siteB)->setActive(true);
        $this->work=(new Work())->setTitle('Œuvre de test')->setCategory('book')->setLanguage('fr');
        $edition=(new Edition())->setWork($this->work)->setPublisher('Test Editions');
        $this->copy=(new Copy())->setBarcode('COPY-001')->setEdition($edition)->setLibrary($this->siteA)->setStatus('available')->setCondition('good');
        $this->copy2=(new Copy())->setBarcode('COPY-002')->setEdition($edition)->setLibrary($this->siteA)->setStatus('available')->setCondition('good');
        foreach([$this->siteA,$this->siteB,$plan,$this->member,$this->other,$this->work,$edition,$this->copy,$this->copy2] as $e) {
            $this->em->persist($e);
        }
        $this->em->flush();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        unset($this->em,$this->loans,$this->reservations,$this->transfers);
    }

    public function testBorrowAndQuota(): void
    {
        $loan=$this->loans->borrow($this->copy->getId(),$this->member,new \DateTimeImmutable('2026-12-01 10:00:00'));
        self::assertSame('active',$loan->getStatus());
        self::assertSame('borrowed',$this->copy->getStatus());
        $this->expectException(DomainException::class);
        $this->loans->borrow($this->copy2->getId(),$this->member);
    }

    public function testReturnCreatesLatePenalty(): void
    {
        $this->loans->borrow($this->copy->getId(),$this->member,new \DateTimeImmutable('2026-11-20 10:00:00'));
        $penalty=$this->loans->giveBack($this->em->getRepository(Loan::class)->findOneBy(['member'=>$this->member])->getId(),new \DateTimeImmutable('2026-12-01 10:00:00'));
        self::assertNotNull($penalty);
        self::assertSame(400,$penalty->getAmountCents());
        self::assertSame('available',$this->copy->getStatus());
    }

    public function testRenewWithoutQueue(): void
    {
        $loan=$this->loans->borrow($this->copy->getId(),$this->member);
        $oldDue=$loan->getDueAt();
        $this->loans->renew($loan->getId());
        self::assertSame(1,$loan->getRenewalCount());
        self::assertGreaterThan($oldDue,$loan->getDueAt());
    }

    public function testRenewRejectedWhenAnotherMemberWaits(): void
    {
        $this->copy2->setStatus('borrowed');
        $loan=$this->loans->borrow($this->copy->getId(),$this->member);
        $this->reservations->reserve($this->work,$this->other,$this->siteA);
        $this->expectException(DomainException::class);
        $this->loans->renew($loan->getId());
    }

    public function testFirstReservationGetsCopyOnReturn(): void
    {
        $loan=$this->loans->borrow($this->copy->getId(),$this->member);
        $this->copy2->setStatus('borrowed');
        $this->em->flush();
        $res=$this->reservations->reserve($this->work,$this->other,$this->siteA,new \DateTimeImmutable('2026-11-25 09:00:00'));
        $this->loans->giveBack($loan->getId(),new \DateTimeImmutable('2026-12-01 09:00:00'));
        self::assertSame('ready',$res->getStatus());
        self::assertSame('reserved',$this->copy->getStatus());
        self::assertSame($this->copy->getId(),$res->getCopy()?->getId());
    }

    public function testTransferNeededForOtherSite(): void
    {
        $loan=$this->loans->borrow($this->copy->getId(),$this->member);
        $this->copy2->setStatus('borrowed');
        $this->em->flush();
        $res=$this->reservations->reserve($this->work,$this->other,$this->siteB);
        self::assertSame('waiting',$res->getStatus());
        $this->loans->giveBack($loan->getId());
        self::assertSame('in_transit',$res->getStatus());
        $transfer=$this->em->getRepository(Transfer::class)->findOneBy(['copy'=>$this->copy]);
        self::assertNotNull($transfer);
        $this->transfers->complete($transfer->getId());
        self::assertSame('ready',$res->getStatus());
        self::assertSame($this->siteB->getId(),$this->copy->getLibrary()?->getId());
    }

    public function testLostCopyGeneratesPenalty(): void
    {
        $loan=$this->loans->borrow($this->copy->getId(),$this->member);
        $fine=$this->loans->reportLost($loan->getId(),2400);
        self::assertSame(2400,$fine->getAmountCents());
        self::assertSame('lost',$this->copy->getStatus());
    }

    public function testDuplicateReservationIsBlocked(): void
    {
        $this->reservations->reserve($this->work,$this->member,$this->siteA);
        $this->expectException(DomainException::class);
        $this->reservations->reserve($this->work,$this->member,$this->siteA);
    }

    public function testQueueIsFirstInFirstOut(): void
    {
        $this->copy->setStatus('borrowed');
        $this->copy2->setStatus('borrowed');
        $this->em->flush();
        $a=$this->reservations->reserve($this->work,$this->other,$this->siteA,new \DateTimeImmutable('2026-12-01 08:00:00'));
        $b=$this->reservations->reserve($this->work,$this->member,$this->siteA,new \DateTimeImmutable('2026-12-01 09:00:00'));
        self::assertSame($a->getId(),$this->reservations->firstWaiting($this->work)?->getId());
        $this->reservations->assignReturnedCopy($this->copy,new \DateTimeImmutable());
        self::assertSame('ready',$a->getStatus());
        self::assertSame('waiting',$b->getStatus());
    }

    public function testAvailableCopyAtOtherSiteStartsTransferImmediately(): void
    {
        $this->copy->setStatus('borrowed');
        $this->copy2->setStatus('borrowed');
        $remote=(new Copy())->setBarcode('COPY-REMOTE')->setEdition($this->copy->getEdition())
            ->setLibrary($this->siteB)->setStatus('available')->setCondition('good');
        $this->em->persist($remote);
        $this->em->flush();

        $reservation=$this->reservations->reserve($this->work,$this->member,$this->siteA);
        self::assertSame('in_transit',$reservation->getStatus());
        self::assertSame('transfer',$remote->getStatus());
        $transfer=$this->em->getRepository(Transfer::class)->findOneBy(['copy'=>$remote]);
        self::assertNotNull($transfer);
        $this->transfers->complete($transfer->getId(),new \DateTimeImmutable('2026-12-02 12:00:00'));
        self::assertSame('ready',$reservation->getStatus());
        self::assertSame('reserved',$remote->getStatus());
        self::assertSame($this->siteA->getId(),$remote->getLibrary()?->getId());
    }

    public function testCancellingReadyReservationReleasesCopy(): void
    {
        $reservation=$this->reservations->reserve($this->work,$this->member,$this->siteA);
        self::assertSame('ready',$reservation->getStatus());
        $this->reservations->cancel($reservation->getId(),$this->member);
        self::assertSame('cancelled',$reservation->getStatus());
        self::assertSame('available',$this->copy->getStatus());
    }

    public function testReadyReservationExpiresAfter72Hours(): void
    {
        $now=new \DateTimeImmutable('2026-12-01 10:00:00');
        $reservation=$this->reservations->reserve($this->work,$this->member,$this->siteA,$now);
        self::assertSame('ready',$reservation->getStatus());
        self::assertSame(1,$this->reservations->expireReady($now->modify('+73 hours')));
        self::assertSame('expired',$reservation->getStatus());
        self::assertSame('available',$this->copy->getStatus());
    }

    public function testDamagedCopyGeneratesPenalty(): void
    {
        $loan=$this->loans->borrow($this->copy->getId(),$this->member);
        $fine=$this->loans->reportDamaged($loan->getId(),900);
        self::assertSame(900,$fine->getAmountCents());
        self::assertSame('damaged',$this->copy->getStatus());
    }

}
