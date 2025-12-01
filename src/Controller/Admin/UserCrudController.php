<?php

namespace App\Controller\Admin;

use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;

class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }
     public function configureFields(string $pageName): iterable
{
    return [
        IdField::new('id')->hideOnForm(),

        TextField::new('email'),

        
        TextField::new('password')
            ->onlyOnForms(),

        
        ChoiceField::new('roles')
            ->setLabel('Roles')
            ->setChoices([
                'SUPER ADMIN' => 'ROLE_SUPER_ADMIN',
                'ADMIN' => 'ROLE_ADMIN',
                'EDITEUR' => 'ROLE_EDITOR',
            ])
            ->allowMultipleChoices() 
            ->renderExpanded(false)
            ->renderAsBadges(),
            

   
       
    ];
}
    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('email');
    }
}
