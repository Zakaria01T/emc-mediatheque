<?php
declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\Work;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PagesTest extends WebTestCase
{
    public function testHomeAndCatalogPubliclyAccessible(): void
    {
        $client=static::createClient();
        $em=static::getContainer()->get(EntityManagerInterface::class);
        $meta=$em->getMetadataFactory()->getAllMetadata();
        $schema=new SchemaTool($em);
        $schema->dropSchema($meta);$schema->createSchema($meta);
        $em->persist((new Work())->setTitle('Livre public')->setCategory('book'));
        $em->flush();
        $client->request('GET','/');
        self::assertResponseIsSuccessful();
        $client->request('GET','/catalog?q=Livre');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Livre public',$client->getResponse()->getContent());
    }

    public function testAccountAndStaffRequireAuthentication(): void
    {
        $client=static::createClient();
        $client->request('GET','/account');
        self::assertResponseRedirects('/login');
        $client->request('GET','/staff');
        self::assertResponseRedirects('/login');
    }

    public function testLoginPageLoads(): void
    {
        $client=static::createClient();
        $client->request('GET','/login');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Se connecter',$client->getResponse()->getContent());
    }
}
