<?php

namespace App\Controller\Admin;

use App\Entity\Jeu;
use App\Form\JeuType;
use App\Repository\JeuRepository;
use App\Security\Voter\JeuVoter;
use Doctrine\ORM\EntityManagerInterface;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/jeu')]
final class JeuController extends AbstractController
{
    #[Route('', name: 'app_admin_jeu_index', methods: ['GET'])]
    public function index(JeuRepository $repository, Request $request): Response
    {
        $jeux = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($repository->findAllOrderedByTitre()),
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('admin/jeu/index.html.twig', [
            'jeux' => $jeux,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_jeu_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Jeu $jeu): Response
    {
        return $this->render('admin/jeu/show.html.twig', [
            'jeu' => $jeu,
        ]);
    }

    #[Route('/new', name: 'app_admin_jeu_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_jeu_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function form(?Jeu $jeu, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Sur la route de modification, un identifiant inconnu ne doit pas créer un nouvel élément
        if ($jeu === null && $request->attributes->get('_route') === 'app_admin_jeu_edit') {
            throw $this->createNotFoundException('Jeu introuvable');
        }

        if ($jeu === null) {
            $this->denyAccessUnlessGranted('ROLE_AJOUT_JEU');
        } elseif (!$this->isGranted('ROLE_EDITION_JEU')) {
            // Sans le rôle d'édition, seul le créateur du jeu peut le modifier
            $this->denyAccessUnlessGranted(JeuVoter::IS_CREATOR, $jeu);
        }

        if ($jeu === null) {
            $jeu = new Jeu();
            // Le créateur vient de la session, jamais du formulaire
            $jeu->setCreatedBy($this->getUser());
        }

        $form = $this->createForm(JeuType::class, $jeu);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($jeu);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_jeu_index');
        }

        return $this->render('admin/jeu/form.html.twig', [
            'form' => $form,
        ]);
    }
}
