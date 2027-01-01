<?php

namespace App\Controller;

use App\Entity\Jeu;
use App\Enum\StatutExemplaire;
use App\Repository\ExemplaireRepository;
use App\Repository\JeuRepository;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JeuController extends AbstractController
{
    #[Route('/jeux', name: 'app_jeu_index', methods: ['GET'])]
    public function index(JeuRepository $repository, Request $request): Response
    {
        $jeux = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($repository->findAllOrderedByTitre()),
            $request->query->getInt('page', 1),
            20
        );

        return $this->render('jeu/index.html.twig', [
            'jeux' => $jeux,
        ]);
    }

    #[Route('/jeux/{id}', name: 'app_jeu_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Jeu $jeu, ExemplaireRepository $exemplaireRepository): Response
    {
        $exemplaires = $jeu === null ? [] : $exemplaireRepository->findBy(
            ['jeu' => $jeu, 'statut' => StatutExemplaire::EnVente],
            ['prix' => 'ASC']
        );

        return $this->render('jeu/show.html.twig', [
            'jeu' => $jeu,
            'exemplaires' => $exemplaires,
        ]);
    }
}
