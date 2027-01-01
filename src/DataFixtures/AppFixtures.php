<?php

namespace App\DataFixtures;

use App\Enum\EtatExemplaire;
use App\Enum\StatutExemplaire;
use App\Factory\EditeurFactory;
use App\Factory\ExemplaireFactory;
use App\Factory\JeuFactory;
use App\Factory\StudioFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    // L'ordre compte : chaque élément a besoin que ceux auxquels il se rattache existent déjà
    public function load(ObjectManager $manager): void
    {
        // 1. Les quatre comptes fixes
        $admin = UserFactory::createOne(['email' => 'admin@gameshelf.test', 'prenom' => 'Alice', 'nom' => 'Admin', 'roles' => ['ROLE_ADMIN']]);
        $edition = UserFactory::createOne(['email' => 'edition@gameshelf.test', 'prenom' => 'Eddy', 'nom' => 'Edition', 'roles' => ['ROLE_EDITION_JEU']]);
        $ajout = UserFactory::createOne(['email' => 'ajout@gameshelf.test', 'prenom' => 'Ana', 'nom' => 'Ajout', 'roles' => ['ROLE_AJOUT_JEU']]);
        UserFactory::createOne(['email' => 'lecture@gameshelf.test', 'prenom' => 'Léo', 'nom' => 'Lecture']);

        // 2. Les éditeurs et les studios
        EditeurFactory::createMany(15);
        StudioFactory::createMany(20);

        // 3. Les jeux, répartis à tour de rôle entre les comptes qui peuvent en ajouter
        $createurs = [$admin, $edition, $ajout];
        $jeux = [];
        for ($i = 0; $i < 40; ++$i) {
            $jeux[] = JeuFactory::createOne(['createdBy' => $createurs[$i % 3]]);
        }

        // 4. Les exemplaires. Le premier jeu n'a qu'un exemplaire vendu : aucun en vente
        $jeuSansVente = array_shift($jeux);
        ExemplaireFactory::createOne(['jeu' => $jeuSansVente, 'statut' => StatutExemplaire::Vendu]);

        // Au moins un exemplaire de chaque état et de chaque statut
        foreach (EtatExemplaire::cases() as $etat) {
            foreach (StatutExemplaire::cases() as $statut) {
                ExemplaireFactory::createOne(['jeu' => $jeux[array_rand($jeux)], 'etat' => $etat, 'statut' => $statut]);
            }
        }

        ExemplaireFactory::createMany(120, fn () => ['jeu' => $jeux[array_rand($jeux)]]);
    }
}
