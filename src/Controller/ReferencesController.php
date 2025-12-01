<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ReferencesRepository;

final class ReferencesController extends AbstractController
{
  
    #[Route('/references', name: 'app_references')]
        public function index(ReferencesRepository $referencesRepository): Response
        {
            $references = $referencesRepository->findAll();

            return $this->render('references/references.html.twig', [
                'references' => $references,  
        ]);
}
}
