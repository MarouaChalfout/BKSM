<?php

namespace App\Controller\Admin;

use App\Entity\Secteurs;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;

class SecteursCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Secteurs::class;
    }

   
    public function configureFields(string $pageName): iterable
    {
         return [
            IdField::new('id')->hideOnForm(),
            TextField::new('titre'),
            ImageField::new('image', 'Image')
                ->setUploadDir('public/uploads/Secteurs') 
                ->setBasePath('uploads/Secteurs') 
                ->setRequired(false),
            
        ];
    }
  
}
