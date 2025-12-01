<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Contactez;
use App\Entity\Actualites;
use App\Form\ContactezType;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;

final class ContactezController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function contact(Request $request, EntityManagerInterface $em): Response
    {
        $contact = new Contactez();
        $contact->setCreatedAt(new \DateTime());
        $actualites = $em->getRepository(Actualites::class)
                         ->findBy([], ['id' => 'DESC'], 3);

        $form = $this->createForm(ContactezType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($contact);
            $em->flush();
            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contactez/Contactez-nous.html.twig', [
            'form' => $form->createView(),
            'actualites' => $actualites,
        ]);
    }
}
