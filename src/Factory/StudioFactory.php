<?php

namespace App\Factory;

use App\Entity\Studio;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Studio>
 */
final class StudioFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Studio::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        $fondation = \DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween('-40 years', '-3 years'));

        return [
            'nom' => self::faker()->unique()->company().' Studio',
            'dateFondation' => $fondation,
            // Un studio sur quatre est fermé, forcément après sa fondation
            'dateFermeture' => self::faker()->boolean(25)
                ? \DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween($fondation->modify('+1 year')->format('Y-m-d'), 'now'))
                : null,
            'pays' => self::faker()->country(),
        ];
    }
}
