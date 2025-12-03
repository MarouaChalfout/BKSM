<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ActualitesRepository;
use App\Repository\ReferencesRepository;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(ActualitesRepository $actualitesRepository, ReferencesRepository $referencesRepository): Response
    {
        $actualites = $actualitesRepository->findBy([], ['dateCreation' => 'DESC']); 
        $references = $referencesRepository->findAll();
        return $this->render('home/index.html.twig', [
           'actualites' => $actualites, 
           'references' => $references, 
        ]);
    }
}
