<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    #[Route('/blog', name: 'blog')]
    public function index(): Response
    {
        return $this->render('blog/blog.html.twig');
    }

    #[Route('/blog/post-1', name: 'single_post')]
    public function show(): Response
    {
        return $this->render('blog/single_post.html.twig');
    }
}
