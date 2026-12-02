<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Work;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

final class WorkCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Work::class; }
    public function configureFields(string $pageName): iterable
    {
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\IdField::new('id')->onlyOnIndex();
        yield TextField::new('title');
        yield TextareaField::new('description');
        yield TextField::new('category');
        yield TextField::new('language');
    }

}
