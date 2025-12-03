<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProduitsController extends AbstractController
{
    #[Route('/produits/speed-wms', name: 'app_produits_speed-wms')]
    public function speedwms(): Response
    {
        return $this->render('produits/index.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
    #[Route('/produits/foxy-aps', name: 'app_produits_foxy-aps')]
    public function foxyAps(): Response
    {
        return $this->render('produits/produit-foxy.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
    #[Route('/produits/taxy', name: 'app_produits_taxy')]
    public function taxy(): Response
    {
        return $this->render('produits/taxy.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
       #[Route('/produits/solutions-technologiques-sur-mesure', name: 'app_solutions-technologiques-sur-mesure')]
    public function technologiques(): Response
    {
        return $this->render('produits/solutions-technologiques-sur-mesure.html.twig', [
            'controller_name' => 'AproposController',
        ]);
    }
}
