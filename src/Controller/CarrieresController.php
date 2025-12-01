<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Carrieres;
use App\Form\CarrieresType;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

final class CarrieresController extends AbstractController
{
    #[Route('/carrieres', name: 'app_carrieres')]
    public function carrieres(Request $request, EntityManagerInterface $em): Response
    {
        $carrieres = new Carrieres();

      
        $form = $this->createForm(CarrieresType::class, $carrieres);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $file = $form->get('cv')->getData();

            if ($file) {
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

               
                $safeFilename = transliterator_transliterate(
                    'Any-Latin; Latin-ASCII; [^A-Za-z0-9_] remove; Lower()',
                    $originalFilename
                );

                $newFilename = md5(uniqid()) . '.' . $file->guessExtension();

                try {
                    $file->move(
                        $this->getParameter('cv_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                    
                }

                $carrieres->setCv($newFilename);
            }

            $em->persist($carrieres);
            $em->flush();

            
        }

        return $this->render('carrieres/carrirres.hmtl.twig', [
            'form' => $form->createView(),
        ]);
    }
}
