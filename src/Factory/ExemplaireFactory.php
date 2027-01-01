<?php

namespace App\Factory;

use App\Entity\Exemplaire;
use App\Enum\EtatExemplaire;
use App\Enum\StatutExemplaire;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Exemplaire>
 */
final class ExemplaireFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Exemplaire::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'jeu' => JeuFactory::random(),
            'etat' => self::faker()->randomElement(EtatExemplaire::cases()),
            'statut' => self::faker()->randomElement(StatutExemplaire::cases()),
            'prix' => self::faker()->randomFloat(2, 5, 70),
            'dateEntree' => \DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween('-2 years', 'now')),
            'remarque' => self::faker()->optional(0.2)->realText(80),
        ];
    }
}
