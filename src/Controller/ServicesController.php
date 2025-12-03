<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ServicesController extends AbstractController
{
    #[Route('/services/audit-conseil', name: 'app_service_audit')]
    public function audit(): Response
    {
        return $this->render('services/service _audit_conseil.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
    #[Route('/services/materiel-et-technologies', name: 'app_service_accompagnement')]
    public function accompagnement(): Response
    {
        return $this->render('services/service_accompagnement.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
    #[Route('/services/accompagnement-et-formation', name: 'app_service_formation')]
    public function formation(): Response
    {
        return $this->render('services/service_formation.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
    #[Route('/services/integrateur-progiciel', name: 'app_service_integrateur_progiciel ')]
    public function Integrateur(): Response
    {
        return $this->render('services/service_Integrateur_progiciel .html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
}
