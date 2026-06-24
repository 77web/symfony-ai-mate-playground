<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Article;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/blog')]
class BlogController extends AbstractController
{
    #[Route('/', name: 'blog_index')]
    public function index(
        EntityManagerInterface $entityManager,
    ): Response {
        return $this->render('blog/index.html.twig', [
            'articles' => $entityManager->getRepository(Article::class)->findAll(),
        ]);
    }
}
