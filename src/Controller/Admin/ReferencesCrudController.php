<?php

namespace App\Controller\Admin;

use App\Entity\References;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;

class ReferencesCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return References::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('titre'),
            ImageField::new('image', 'Image')
                ->setUploadDir('public/uploads/References') 
                ->setBasePath('uploads/References') 
                ->setRequired(false),
            
        ];
    }
    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('titre');
    }
}
