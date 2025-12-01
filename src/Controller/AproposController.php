<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\SecteursRepository ;


final class AproposController extends AbstractController
{
    #[Route('/a-propos/specialiste-du-wms', name: 'app_apropos_specialiste')]
    public function specialiste(): Response
    {
        return $this->render('apropos/a-propos-Specialiste.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
    #[Route('/a-propos/nos-metiers', name: 'app_apropos_nos-metiers')]
    public function metiers(): Response
    {
        return $this->render('apropos/a-propos-nos-metiers.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
    #[Route('/a-propos/secteurs', name: 'app_secteurs')]
        public function secteurs(SecteursRepository $secteursRepository): Response
        {
            $secteurs = $secteursRepository->findAll();

            return $this->render('apropos/a-propos-secteurs.html.twig', [
                'secteurs' => $secteurs,  
        ]);
   
}}
