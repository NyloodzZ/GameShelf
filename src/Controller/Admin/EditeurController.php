<?php

namespace App\Controller\Admin;

use App\Entity\Editeur;
use App\Form\EditeurType;
use App\Repository\EditeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/editeur')]
final class EditeurController extends AbstractController
{
    #[Route('', name: 'app_admin_editeur_index', methods: ['GET'])]
    public function index(EditeurRepository $repository, Request $request): Response
    {
        $editeurs = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($repository->findAllOrderedByNom()),
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('admin/editeur/index.html.twig', [
            'editeurs' => $editeurs,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_editeur_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Editeur $editeur): Response
    {
        return $this->render('admin/editeur/show.html.twig', [
            'editeur' => $editeur,
        ]);
    }

    #[Route('/new', name: 'app_admin_editeur_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_editeur_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function form(?Editeur $editeur, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Sur la route de modification, un identifiant inconnu ne doit pas créer un nouvel élément
        if ($editeur === null && $request->attributes->get('_route') === 'app_admin_editeur_edit') {
            throw $this->createNotFoundException('Éditeur introuvable');
        }

        $this->denyAccessUnlessGranted($editeur === null ? 'ROLE_AJOUT_JEU' : 'ROLE_EDITION_JEU');

        $editeur ??= new Editeur();

        $form = $this->createForm(EditeurType::class, $editeur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($editeur);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_editeur_index');
        }

        return $this->render('admin/editeur/form.html.twig', [
            'form' => $form,
        ]);
    }
}
