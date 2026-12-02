<?php
declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\{Library,Subscription,User,Work,Edition,Copy,Loan,Contributor,Contribution};
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        $sites = [];
        foreach ([['Médiathèque Centre', '12 rue de la Culture'], ['Médiathèque Sud', '8 avenue des Arts']] as [$name,$address]) {
            $site=(new Library())->setName($name)->setAddress($address)->setCity('Agadir');
            $manager->persist($site); $sites[]=$site;
        }
        $plans = [];
        foreach ([['Découverte',2,14,100,1],['Classique',5,21,50,2],['Premium',10,30,25,3]] as [$name,$max,$days,$fine,$renew]) {
            $plan=(new Subscription())->setName($name)->setMaxLoans($max)->setLoanDays($days)->setFinePerDay($fine)->setMaxRenewals($renew);
            $manager->persist($plan); $plans[]=$plan;
        }
        $users=[];
        foreach ([['admin@mediatheque.test','Administrateur', ['ROLE_ADMIN','ROLE_LIBRARIAN']],['agent@mediatheque.test','Bibliothécaire', ['ROLE_LIBRARIAN']],['member@mediatheque.test','Adhérent Démo',['ROLE_MEMBER']]] as [$email,$name,$roles]) {
            $user=(new User())->setEmail($email)->setFullName($name)->setRoles($roles)->setSubscription($plans[1])->setHomeLibrary($sites[0])->setActive(true);
            $user->setPassword($this->hasher->hashPassword($user,'Demo1234!'));
            $manager->persist($user); $users[]=$user;
        }
        for($i=1;$i<=35;$i++) {
            $user=(new User())->setEmail(sprintf('adherent%03d@example.test',$i))->setFullName('Adhérent '.$i)->setRoles(['ROLE_MEMBER'])->setSubscription($plans[$i%3])->setHomeLibrary($sites[$i%2])->setActive(true);
            $user->setPassword($this->hasher->hashPassword($user,'Demo1234!'));$manager->persist($user);$users[]=$user;
        }
        $authors=[];
        for($a=1;$a<=24;$a++){ $author=(new Contributor())->setName('Auteur '.$a);$manager->persist($author);$authors[]=$author; }
        for($i=1;$i<=300;$i++){
            $category=['book','comic','dvd'][$i%3];
            $work=(new Work())->setTitle(sprintf('%s de démonstration %03d',ucfirst($category),$i))->setCategory($category)->setLanguage('fr')->setDescription('Notice de démonstration pour le catalogue.');
            $manager->persist($work);
            $contribution=(new Contribution())->setWork($work)->setContributor($authors[$i%24])->setRole('author');$manager->persist($contribution);
            $edition=(new Edition())->setWork($work)->setPublisher('EMC Editions')->setPublicationYear(2010+$i%16);
            $manager->persist($edition);
            for($j=1;$j<=2;$j++){
                $copy=(new Copy())->setEdition($edition)->setLibrary($sites[($i+$j)%2])->setBarcode(sprintf('EMC-%04d-%02d',$i,$j))->setStatus('available')->setCondition('good');
                $manager->persist($copy);
                if($i<=25 && $j===1){
                    $borrowed=new \DateTimeImmutable('-'.(10+$i%25).' days');
                    $loan=(new Loan())->setCopy($copy)->setMember($users[2+$i%36])->setBorrowedAt($borrowed)->setDueAt($borrowed->modify('+21 days'))->setRenewalCount(0)->setStatus('active');
                    $copy->setStatus('borrowed');$manager->persist($loan);
                }
            }
        }
        $manager->flush();

        // A small returned-loan history complements the currently active demo loans.
        $availableCopies=$manager->getRepository(Copy::class)->findBy(['status'=>'available'],['id'=>'ASC'],15);
        $members=$manager->getRepository(User::class)->findBy([],['id'=>'ASC']);
        foreach($availableCopies as $index=>$copy) {
            $borrowed=new \\DateTimeImmutable('-'.(100+$index).' days');
            $past=(new Loan())->setCopy($copy)->setMember($members[3+($index%max(1,count($members)-3))])
                ->setBorrowedAt($borrowed)->setDueAt($borrowed->modify('+21 days'))
                ->setReturnedAt($borrowed->modify('+24 days'))->setRenewalCount(0)->setStatus('returned');
            $manager->persist($past);
        }
        $manager->flush();
    }
}
