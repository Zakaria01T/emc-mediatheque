<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Copy;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\{Actions,Action};
use EasyCorp\Bundle\EasyAdminBundle\Field\{IdField,TextField,AssociationField};

final class CopyCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Copy::class; }

    public function createEntity(string $entityFqcn): Copy
    {
        return (new Copy())->setStatus('available')->setCondition('good');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield AssociationField::new('edition');
        yield AssociationField::new('library');
        yield TextField::new('barcode');
        yield TextField::new('status')->hideOnForm();
        yield TextField::new('condition')->hideOnForm();
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions->disable(Action::DELETE);
    }
}
