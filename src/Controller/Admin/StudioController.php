<?php

namespace App\Controller\Admin;

use App\Entity\Studio;
use App\Form\StudioType;
use App\Repository\StudioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/studio')]
final class StudioController extends AbstractController
{
    #[Route('', name: 'app_admin_studio_index', methods: ['GET'])]
    public function index(StudioRepository $repository, Request $request): Response
    {
        // createFromFormat renvoie false si la date est absente ou mal formée : on l'ignore
        $debut = \DateTimeImmutable::createFromFormat('!Y-m-d', $request->query->getString('start')) ?: null;
        $fin = \DateTimeImmutable::createFromFormat('!Y-m-d', $request->query->getString('end')) ?: null;

        $studios = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($repository->findByDateFondation($debut, $fin)),
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('admin/studio/index.html.twig', [
            'studios' => $studios,
            'start' => $debut?->format('Y-m-d'),
            'end' => $fin?->format('Y-m-d'),
        ]);
    }

    #[Route('/{id}', name: 'app_admin_studio_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Studio $studio): Response
    {
        return $this->render('admin/studio/show.html.twig', [
            'studio' => $studio,
        ]);
    }

    #[Route('/new', name: 'app_admin_studio_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_studio_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function form(?Studio $studio, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Sur la route de modification, un identifiant inconnu ne doit pas créer un nouvel élément
        if ($studio === null && $request->attributes->get('_route') === 'app_admin_studio_edit') {
            throw $this->createNotFoundException('Studio introuvable');
        }

        $this->denyAccessUnlessGranted($studio === null ? 'ROLE_AJOUT_JEU' : 'ROLE_EDITION_JEU');

        $studio ??= new Studio();

        $form = $this->createForm(StudioType::class, $studio);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($studio);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_studio_index');
        }

        return $this->render('admin/studio/form.html.twig', [
            'form' => $form,
        ]);
    }
}
