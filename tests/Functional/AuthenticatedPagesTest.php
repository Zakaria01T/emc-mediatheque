<?php
declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\{Library,Subscription,User};
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AuthenticatedPagesTest extends WebTestCase
{
    public function testLibrarianCanOpenStaffStatsImportAndAdmin(): void
    {
        $client=static::createClient();
        $em=static::getContainer()->get(EntityManagerInterface::class);
        $meta=$em->getMetadataFactory()->getAllMetadata();
        $schema=new SchemaTool($em);
        $schema->dropSchema($meta);
        $schema->createSchema($meta);

        $library=(new Library())->setName('Centre')->setAddress('Rue A')->setCity('Agadir');
        $plan=(new Subscription())->setName('Classique')->setLoanDays(14)->setMaxLoans(5)
            ->setFinePerDay(100)->setMaxRenewals(2);
        $user=(new User())->setEmail('agent@test.local')->setFullName('Agent de test')
            ->setPassword('test-only')->setRoles(['ROLE_LIBRARIAN'])
            ->setSubscription($plan)->setHomeLibrary($library)->setActive(true);
        foreach([$library,$plan,$user] as $entity) { $em->persist($entity); }
        $em->flush();

        $client->loginUser($user);
        foreach(['/staff','/staff/stats','/staff/import','/admin'] as $path) {
            $client->request('GET',$path);
            self::assertResponseIsSuccessful('Failed to load '.$path);
        }
    }

    public function testMemberCanOpenAccountButCannotOpenStaff(): void
    {
        $client=static::createClient();
        $em=static::getContainer()->get(EntityManagerInterface::class);
        $meta=$em->getMetadataFactory()->getAllMetadata();
        $schema=new SchemaTool($em);
        $schema->dropSchema($meta);
        $schema->createSchema($meta);

        $library=(new Library())->setName('Centre')->setAddress('Rue A')->setCity('Agadir');
        $plan=(new Subscription())->setName('Découverte')->setLoanDays(14)->setMaxLoans(2)->setFinePerDay(100)->setMaxRenewals(1);
        $user=(new User())->setEmail('member@test.local')->setFullName('Adhérent de test')
            ->setPassword('test-only')->setRoles(['ROLE_MEMBER'])
            ->setSubscription($plan)->setHomeLibrary($library)->setActive(true);
        foreach([$library,$plan,$user] as $entity) { $em->persist($entity); }
        $em->flush();

        $client->loginUser($user);
        $client->request('GET','/account');
        self::assertResponseIsSuccessful();
        $client->request('GET','/staff');
        self::assertResponseStatusCodeSame(403);
        $client->request('GET','/admin');
        self::assertResponseStatusCodeSame(403);
    }
}
