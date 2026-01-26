<?php

namespace App\Controller;

use App\Entity\Post;
use App\Entity\User;
use App\Repository\PostRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class BlogController extends AbstractController
{
    #[Route('/blog', name: 'blog')]
    public function index(PostRepository $postRepository): Response
    {
        $posts = $postRepository->findBy([], ['createdAt' => 'DESC']);
        
        return $this->render('blog/blog.html.twig', [
            'posts' => $posts
        ]);
    }

    #[Route('/blog/post-1', name: 'single_post')]
    public function show(): Response
    {
        return $this->render('blog/single_post.html.twig');
    }
    
    #[Route('/blog/{id}', name: 'blog_ver')]
    public function ver(Post $post): Response
    {
        return $this->render('blog/ver.html.twig', [
            'post' => $post,
        ]);
    }

    #[Route('/blog/autor/{id}', name: 'blog_autor')]
    public function autor(User $user): Response
    {
    
        return $this->render('blog/index.html.twig', [
            'posts' => $user->getPosts(),
            'titulo_extra' => 'Transmisiones de ' . $user->getUserIdentifier()

        ]);
    }
}

