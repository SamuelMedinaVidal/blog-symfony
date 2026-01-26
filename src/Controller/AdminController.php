<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostType;
use App\Repository\ContactoRepository;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function index(ContactoRepository $repo, PostRepository $postRepo): Response
    {
        return $this->render('admin/index.html.twig', [
            'contactos' => $repo->findAll(),
            'posts' => $postRepo->findBy([],['createdAt' => 'DESC'])
            ]);
    }

    #[Route('/contacto/borrar/{id}', name:'admin_contacto_borrar')]
    public function borrar(int $id, EntityManagerInterface $entityManager, ContactoRepository $repo): Response
    {
        $contacto = $repo->find($id);

        if ($contacto) {
            $entityManager->remove($contacto);
            $entityManager->flush();
            $this->addFlash('success', 'Transmisión eliminada del núcleo.');
        }

        return $this->redirectToRoute('admin_dashboard');
    }

    #[Route('/post/nuevo', name:'admin_post_nuevo')]
    public function nuevoPost(Request $request, EntityManagerInterface $entityManager): Response    
    {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()){
            $post->setAuthor($this->getUser());

            $entityManager->persist($post);
            $entityManager->flush();

            $this->addFlash('success', 'Transmisión de datos completada: El post ya está en la red.');

            return $this->redirectToRoute('blog');
        }

        return $this->render('admin/post_form.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/post/borrar/{id}', name: 'admin_post_borrar')]
    public function borrarPost(Post $post, EntityManagerInterface $entityManager): Response
    {
        if ($post) {
            $entityManager->remove($post);
            $entityManager->flush();
            $this->addFlash('success', 'La transmisión ha sido eliminada permanentemente del archivo neural.');
        }

        return $this->redirectToRoute('admin_dashboard');
    }
}
