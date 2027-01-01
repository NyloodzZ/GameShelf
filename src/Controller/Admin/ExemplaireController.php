<?php

namespace App\Controller\Admin;

use App\Entity\Exemplaire;
use App\Form\ExemplaireType;
use App\Repository\ExemplaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/exemplaire')]
final class ExemplaireController extends AbstractController
{
    #[Route('', name: 'app_admin_exemplaire_index', methods: ['GET'])]
    public function index(ExemplaireRepository $repository, Request $request): Response
    {
        $exemplaires = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($repository->findAllOrderedByDateEntree()),
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('admin/exemplaire/index.html.twig', [
            'exemplaires' => $exemplaires,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_exemplaire_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Exemplaire $exemplaire): Response
    {
        return $this->render('admin/exemplaire/show.html.twig', [
            'exemplaire' => $exemplaire,
        ]);
    }

    #[Route('/new', name: 'app_admin_exemplaire_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_exemplaire_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function form(?Exemplaire $exemplaire, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Sur la route de modification, un identifiant inconnu ne doit pas créer un nouvel élément
        if ($exemplaire === null && $request->attributes->get('_route') === 'app_admin_exemplaire_edit') {
            throw $this->createNotFoundException('Exemplaire introuvable');
        }

        $this->denyAccessUnlessGranted($exemplaire === null ? 'ROLE_AJOUT_JEU' : 'ROLE_EDITION_JEU');

        $exemplaire ??= new Exemplaire();

        $form = $this->createForm(ExemplaireType::class, $exemplaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($exemplaire);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_exemplaire_index');
        }

        return $this->render('admin/exemplaire/form.html.twig', [
            'form' => $form,
        ]);
    }
}
