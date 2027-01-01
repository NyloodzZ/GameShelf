# GameShelf

Site d'une boutique de jeux vidéo d'occasion, réalisé avec **Symfony 7.4** : un catalogue public
et une administration réservée au personnel.

## Prérequis

- PHP 8.2 ou plus
- Composer
- MySQL ou MariaDB, **démarré**
- Git
- Un accès à packagist.org, github.com et cdn.jsdelivr.net (utilisés par `composer install`)
- Facultatif : le binaire [Symfony CLI](https://symfony.com/download)

## Installation

1. Cloner le dépôt :

```
git clone https://github.com/NyloodzZ/GameShelf.git
cd GameShelf
```

2. Installer les dépendances :

```
composer install
```

3. Créer le fichier `.env.local` à la racine, avec l'adresse de votre base. Adaptez l'utilisateur,
   le mot de passe, le port et la version du serveur :

```
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/gameshelf?serverVersion=11.4.9-MariaDB&charset=utf8mb4"
```

Avec MySQL, écrivez par exemple `serverVersion=8.4.0`.

4. Créer la base puis les tables :

```
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

5. Charger les données de test (**cette commande efface le contenu de la base**) :

```
php bin/console doctrine:fixtures:load
```

6. Lancer le serveur :

```
symfony serve
```

Sans le binaire Symfony : `php -S 127.0.0.1:8000 -t public`

7. Ouvrir http://127.0.0.1:8000, cliquer sur « Se connecter » et utiliser un compte de test.

## Comptes de test

| E-mail                   | Rôle               | Mot de passe     |
|--------------------------|--------------------|------------------|
| admin@gameshelf.test     | `ROLE_ADMIN`       | `GameShelf2026!` |
| edition@gameshelf.test   | `ROLE_EDITION_JEU` | `GameShelf2026!` |
| ajout@gameshelf.test     | `ROLE_AJOUT_JEU`   | `GameShelf2026!` |
| lecture@gameshelf.test   | aucun              | `GameShelf2026!` |

## Mode maintenance

Passer la constante `IS_MAINTENANCE` à `true` dans `src/EventListener/MaintenanceListener.php`.
