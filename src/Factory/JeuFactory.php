<?php

namespace App\Factory;

use App\Entity\Jeu;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Jeu>
 */
final class JeuFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Jeu::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'titre' => rtrim(self::faker()->sentence(3), '.'),
            'plateforme' => self::faker()->randomElement(['Switch', 'PS5', 'PS4', 'Xbox Series', 'PC']),
            'ean' => self::faker()->ean13(),
            'jaquette' => 'https://picsum.photos/seed/'.self::faker()->uuid().'/300/400',
            'dateSortie' => \DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween('-25 years', 'now')),
            'resume' => self::faker()->realText(200),
            'dureeVie' => self::faker()->optional()->numberBetween(3, 120),
            // On pioche parmi les éditeurs et les studios déjà créés
            'editeur' => EditeurFactory::random(),
            'studios' => StudioFactory::randomRange(0, 3),
            // Remplacé par AppFixtures, qui choisit parmi les comptes autorisés à ajouter
            'createdBy' => UserFactory::new(),
        ];
    }
}
