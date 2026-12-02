<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Contribution;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class ContributionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Contribution::class; }
    public function configureFields(string $pageName): iterable
    {
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\IdField::new('id')->onlyOnIndex();
        yield AssociationField::new('work');
        yield AssociationField::new('contributor');
        yield TextField::new('role');
    }

}
