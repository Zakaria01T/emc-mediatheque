<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Library;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class LibraryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Library::class; }
    public function configureFields(string $pageName): iterable
    {
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\IdField::new('id')->onlyOnIndex();
        yield TextField::new('name');
        yield TextField::new('address');
        yield TextField::new('city');
    }

}
