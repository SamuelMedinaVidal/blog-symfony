<?php

namespace App\Controller;

use App\Entity\Contacto;
use App\Form\ContactoType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class PageController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('page/index.html.twig');
    }

    #[Route('/about', name:'about')]
    public function about(): Response{
        return $this->render('page/about.html.twig');
    }

    /*
    #[Route('/blog', name:'blog')]
    public function blog(): Response{
        return $this->render('page/blog.html.twig');
    }
    */

    #[Route('/contact', name: 'contact')]
    public function contact(Request $request, EntityManagerInterface $entityManager): Response{
        $contacto = new Contacto();
        $form = $this->createForm(ContactoType::class, $contacto);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()){
            $entityManager->persist($contacto);
            $entityManager->flush();

            $this->addFlash('success', '¡Transmisión recibida en el núcleo de Afterlife!');
            return $this->redirectToRoute('index');
        }

        return $this->render('page/contact.html.twig', ['form' => $form->createView()]);
    }
}
