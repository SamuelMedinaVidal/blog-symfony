<?php

namespace App\Controller;

use App\Repository\ContactoRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function index(ContactoRepository $repo): Response
    {
        return $this->render('admin/index.html.twig', [
            'contactos' => $repo->findAll(),
        ]);
    }
}
