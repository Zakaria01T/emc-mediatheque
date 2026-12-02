<?php
declare(strict_types=1);

namespace App\Tests\Integration;

use App\Entity\{Edition,Work};
use App\Service\OpenLibrary\OpenLibraryImporter;
use Doctrine\ORM\EntityManagerInterface;
use DomainException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class OpenLibraryImporterTest extends KernelTestCase
{
    private EntityManagerInterface $em;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->em=static::getContainer()->get(EntityManagerInterface::class);
        $connection=$this->em->getConnection();
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS=0');
        foreach($this->em->getMetadataFactory()->getAllMetadata() as $metadata) {
            $connection->executeStatement('TRUNCATE TABLE '.$connection->quoteIdentifier($metadata->getTableName()));
        }
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function testImportsSingleIsbn(): void
    {
        $response=new MockResponse(json_encode([
            'title'=>'Un livre de test','publishers'=>['Test Publisher'],
            'publish_date'=>'2012','covers'=>[12345],'authors'=>[],
        ]),['http_code'=>200]);
        $importer=new OpenLibraryImporter(new MockHttpClient($response),$this->em);
        $result=$importer->importIsbn('978-2-070-36002-4');
        self::assertTrue($result['created']);
        self::assertSame('9782070360024',$result['edition']->getIsbn());
        self::assertSame('Un livre de test',$result['edition']->getWork()->getTitle());
        self::assertSame('Test Publisher',$result['edition']->getPublisher());
    }

    public function testDuplicateIsbnDoesNotMakeAnotherHttpRequest(): void
    {
        $response=new MockResponse('{"title":"Encore un livre","authors":[]}', ['http_code'=>200]);
        $importer=new OpenLibraryImporter(new MockHttpClient([$response]),$this->em);
        self::assertTrue($importer->importIsbn('9782070360024')['created']);
        self::assertFalse($importer->importIsbn('9782070360024')['created']);
        self::assertSame(1,$this->em->getRepository(Edition::class)->count([]));
    }

    public function testInvalidIsbnRejectedWithoutNetwork(): void
    {
        $importer=new OpenLibraryImporter(new MockHttpClient([]),$this->em);
        $this->expectException(DomainException::class);
        $importer->importIsbn('test-invalid');
    }

    public function testInvalidIsbnChecksumRejectedWithoutNetwork(): void
    {
        $importer=new OpenLibraryImporter(new MockHttpClient([]),$this->em);
        $this->expectException(DomainException::class);
        $importer->importIsbn('9782070360025');
    }

    public function testValidIsbn10IsAccepted(): void
    {
        $response=new MockResponse('{"title":"ISBN 10 test","authors":[]}', ['http_code'=>200]);
        $importer=new OpenLibraryImporter(new MockHttpClient($response),$this->em);
        self::assertTrue($importer->importIsbn('0306406152')['created']);
    }

    public function testMissingTitleRejected(): void
    {
        $importer=new OpenLibraryImporter(new MockHttpClient(new MockResponse('{}', ['http_code'=>200])),$this->em);
        $this->expectException(DomainException::class);
        $importer->importIsbn('9782070360024');
    }

    public function testBatchReportsResultsAndErrors(): void
    {
        $response=new MockResponse('{"title":"Batch title"}',['http_code'=>200]);
        $importer=new OpenLibraryImporter(new MockHttpClient([$response]),$this->em);
        $result=$importer->importBatch(['9782070360024','9782070360024','invalid']);
        self::assertSame(1,$result['created']);
        self::assertSame(1,$result['existing']);
        self::assertCount(1,$result['errors']);
    }
}
