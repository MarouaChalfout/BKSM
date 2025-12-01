<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ActualitesRepository;
use App\Entity\Actualites;

final class ActualitesController extends AbstractController
{
   #[Route('/actualites', name: 'app_actualites')]
public function index(ActualitesRepository $actualitesRepository): Response
{
    $actualites = $actualitesRepository->findBy([], ['dateCreation' => 'DESC']); 

    return $this->render('actualites/actualites.html.twig', [
        'actualites' => $actualites,  
    ]);
}
#[Route('/actualites/{id}', name: 'app_Actualites_show', methods: ['GET'])]
    public function show(Actualites $actualite ,ActualitesRepository $actualitesRepository): Response
    {
        $autresActualites = $actualitesRepository->findBy([], ['dateCreation' => 'DESC']);
        $autresActualites = array_filter($autresActualites, fn($a) => $a->getId() !== $actualite->getId());
        $autresActualites = array_slice($autresActualites, 0, 3);

            return $this->render('actualites/actualites-article.html.twig', [
                'actualite' => $actualite,           
                'actualites' => $autresActualites,   
            ]);
    }

}
