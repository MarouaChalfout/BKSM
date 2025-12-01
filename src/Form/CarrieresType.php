<?php

namespace App\Form;

use App\Entity\Carrieres;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;




class CarrieresType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       
        $builder
            ->add('nomComplet')
            ->add('email')
            ->add('telephone')
            ->add('poste')
            ->add('message')
            ->add('cv', FileType::class, [
                'label' => 'Document PDF',
                'mapped' => false, // IMPORTANT : sinon Symfony essaie de le mettre dans l’entité directement
                'required' => true,
                'constraints' => [
                    new File([
                        'maxSize' => '2048k',
                        'mimeTypes' => [
                            'application/pdf',
                            'application/x-pdf',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger un fichier PDF valide',
                    ])
                ],
            ]);

    

        
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Carrieres::class,
        ]);
    }
}
