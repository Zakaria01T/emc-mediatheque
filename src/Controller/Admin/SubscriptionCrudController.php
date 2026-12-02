<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Subscription;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class SubscriptionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Subscription::class; }
    public function configureFields(string $pageName): iterable
    {
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\IdField::new('id')->onlyOnIndex();
        yield TextField::new('name');
        yield IntegerField::new('maxLoans');
        yield IntegerField::new('loanDays');
        yield IntegerField::new('finePerDay');
        yield IntegerField::new('maxRenewals');
    }

}
