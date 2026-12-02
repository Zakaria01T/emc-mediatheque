<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Penalty;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;

final class PenaltyCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Penalty::class; }
    public function configureFields(string $pageName): iterable
    {
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\IdField::new('id')->onlyOnIndex();
        yield AssociationField::new('loan');
        yield AssociationField::new('member');
        yield IntegerField::new('amountCents');
        yield TextField::new('reason');
        yield TextField::new('status');
        yield DateTimeField::new('createdAt');
    }
    public function configureActions(Actions $actions): Actions
    {
        return $actions->disable(Action::NEW, Action::EDIT, Action::DELETE);
    }
}
