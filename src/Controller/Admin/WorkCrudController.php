<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Work;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\{IdField,TextField,TextareaField,ChoiceField};

final class WorkCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Work::class; }
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('title');
        yield TextareaField::new('description');
        yield ChoiceField::new('category')->setChoices([
            'Livre'=>'book','Bande dessinée'=>'comic','DVD'=>'dvd',
        ]);
        yield TextField::new('language');
    }
}
