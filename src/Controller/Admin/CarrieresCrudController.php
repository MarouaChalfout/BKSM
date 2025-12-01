<?php

namespace App\Controller\Admin;

use App\Entity\Carrieres;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;



class CarrieresCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Carrieres::class;
    }
      public function configureActions(Actions $actions): Actions
    {
        // Autoriser seulement Show et Delete
        return $actions
            ->disable(Action::NEW, Action::EDIT) 
            ->add(Crud::PAGE_INDEX, Action::DETAIL); 
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('nomComplet'),
            TextField::new('email'),
            TextField::new('telephone'),
            TextField::new('poste'),
            TextareaField::new('message'),
            ImageField::new('cv', 'cv')
            ->setBasePath('/uploads/cv')
            ->setUploadDir('public/uploads/cv')
            ->setUploadedFileNamePattern('[uuid].[extension]')
            ->setRequired(false),
        ];
    }
    
}
