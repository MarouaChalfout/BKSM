<?php

namespace App\Controller\Admin;

use App\Entity\Actualites;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CodeEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;


class ActualitesCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Actualites::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('titre'),
            CodeEditorField::new('contenu'),
            ChoiceField::new('category', 'Catégorie')
                ->setChoices([
                    '#Nouvautés' => '#Nouvautés',
                    '#Press' => '#Press',
                    '##Paroles d’expert'=>'##Paroles d’expert',
                ])
                ->renderExpanded(false) 
                ->renderAsNativeWidget(), 
            DateTimeField::new('date_creation')
                ->setFormTypeOption('data', new \DateTimeImmutable())
                ->hideOnIndex(),
            ImageField::new('image', 'Image')
                ->setUploadDir('public/uploads/actualites') 
                ->setBasePath('uploads/actualites') 
                ->setRequired(false),
        ];
    }
    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('titre')
            ->add('category');

    }
    
}
