<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Copy;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class CopyCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Copy::class; }
    public function configureFields(string $pageName): iterable
    {
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\IdField::new('id')->onlyOnIndex();
        yield AssociationField::new('edition');
        yield AssociationField::new('library');
        yield TextField::new('barcode');
        yield TextField::new('status');
        yield TextField::new('condition');
    }

}
