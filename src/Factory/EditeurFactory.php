<?php

namespace App\Factory;

use App\Entity\Editeur;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Editeur>
 */
final class EditeurFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Editeur::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            // unique() : la contrainte UniqueEntity interdit deux noms identiques
            'nom' => self::faker()->unique()->company(),
        ];
    }
}
