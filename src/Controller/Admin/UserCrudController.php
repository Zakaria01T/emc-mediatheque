<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\{Actions,Action,Crud};
use EasyCorp\Bundle\EasyAdminBundle\Field\{IdField,EmailField,TextField,ChoiceField,AssociationField,BooleanField};
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use DomainException;

#[IsGranted('ROLE_ADMIN')]
final class UserCrudController extends AbstractCrudController
{
    public function __construct(private readonly UserPasswordHasherInterface $hasher) {}

    public static function getEntityFqcn(): string { return User::class; }

    public function createEntity(string $entityFqcn): User
    {
        return (new User())->setRoles(['ROLE_MEMBER'])->setActive(true);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield EmailField::new('email');
        yield TextField::new('fullName','Nom complet');
        yield TextField::new('plainPassword','Mot de passe (laisser vide pour conserver)')
            ->setFormType(PasswordType::class)->setRequired($pageName===Crud::PAGE_NEW)->onlyOnForms();
        yield ChoiceField::new('roles')->setChoices([
            'Adhérent'=>'ROLE_MEMBER',
            'Bibliothécaire'=>'ROLE_LIBRARIAN',
            'Administrateur'=>'ROLE_ADMIN',
            'Utilisateur générique'=>'ROLE_USER',
        ])->allowMultipleChoices();
        yield AssociationField::new('subscription','Formule');
        yield AssociationField::new('homeLibrary','Médiathèque');
        yield BooleanField::new('active');
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions->disable(Action::DELETE);
    }

    public function persistEntity(EntityManagerInterface $em, $entity): void
    {
        $this->hashPassword($entity,true);
        parent::persistEntity($em,$entity);
    }

    public function updateEntity(EntityManagerInterface $em, $entity): void
    {
        $this->hashPassword($entity,false);
        parent::updateEntity($em,$entity);
    }

    private function hashPassword(object $entity,bool $required): void
    {
        if (!$entity instanceof User) { throw new DomainException('Type utilisateur invalide.'); }
        $plain=$entity->getPlainPassword();
        if ($required && (!$plain || strlen($plain)<8)) {
            throw new DomainException('Mot de passe : huit caractères minimum.');
        }
        if ($plain!==null && $plain!=='') {
            if (strlen($plain)<8) { throw new DomainException('Mot de passe trop court.'); }
            $entity->setPassword($this->hasher->hashPassword($entity,$plain));
            $entity->setPlainPassword(null);
        }
    }
}
