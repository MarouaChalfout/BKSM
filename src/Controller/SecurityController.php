<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SecurityController extends AbstractController
{
    #[Route('/security', name: 'app_security')]
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Symfony intercepts this route automatically.
        throw new \LogicException('This method can be blank – it will be intercepted by the logout key on your firewall.');
    }
}
