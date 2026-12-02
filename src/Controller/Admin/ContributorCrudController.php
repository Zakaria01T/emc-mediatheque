<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Contributor;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class ContributorCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Contributor::class; }
    public function configureFields(string $pageName): iterable
    {
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\IdField::new('id')->onlyOnIndex();
        yield TextField::new('name');
    }

}
