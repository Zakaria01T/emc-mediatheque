<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Edition;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

final class EditionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Edition::class; }
    public function configureFields(string $pageName): iterable
    {
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\IdField::new('id')->onlyOnIndex();
        yield AssociationField::new('work');
        yield TextField::new('isbn');
        yield TextField::new('publisher');
        yield IntegerField::new('publicationYear');
        yield UrlField::new('coverUrl');
    }

}
