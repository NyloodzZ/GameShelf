<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JeuController extends AbstractController
{
    #[Route('/jeux', name: 'app_jeu_index')]
    public function index(): Response
    {
        return $this->render('jeu/index.html.twig');
    }

    #[Route('/jeux/{id}', name: 'app_jeu_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        return $this->render('jeu/show.html.twig', [
            'id' => $id,
        ]);
    }
}
