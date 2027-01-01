<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Twig\Environment;

final class MaintenanceListener
{
    // Passer à true pour fermer le site
    private const IS_MAINTENANCE = false;

    public function __construct(private Environment $twig)
    {
    }

    // Priorité élevée : passe avant le routage et le pare-feu
    #[AsEventListener(priority: 255)]
    public function onRequestEvent(RequestEvent $event): void
    {
        if (!self::IS_MAINTENANCE || !$event->isMainRequest()) {
            return;
        }

        // Donner une réponse ici arrête le traitement : aucun contrôleur n'est appelé
        $event->setResponse(new Response($this->twig->render('maintenance.html.twig'), Response::HTTP_SERVICE_UNAVAILABLE));
    }
}
