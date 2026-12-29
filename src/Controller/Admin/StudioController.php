<?php

namespace App\Controller\Admin;

use App\Entity\Studio;
use App\Form\StudioType;
use App\Repository\StudioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/studio')]
final class StudioController extends AbstractController
{
    #[Route('', name: 'app_admin_studio_index', methods: ['GET'])]
    public function index(StudioRepository $repository): Response
    {
        return $this->render('admin/studio/index.html.twig', [
            'studios' => $repository->findBy([], ['nom' => 'ASC']),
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
