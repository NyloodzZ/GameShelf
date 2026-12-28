# GameShelf

Site d'une boutique de jeux vidéo d'occasion, réalisé avec **Symfony 7.4** : un catalogue public
et une administration réservée au personnel.

## Prérequis

- PHP 8.2 ou plus
- Composer
- MySQL ou MariaDB
- Un accès à packagist.org, github.com et cdn.jsdelivr.net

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

3. Créer le fichier `.env.local` à la racine, avec l'adresse de votre base (à adapter) :

```
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/gameshelf?serverVersion=11.4.9-MariaDB&charset=utf8mb4"
```

4. Créer la base :

```
php bin/console doctrine:database:create
```

5. Lancer le serveur :

```
symfony serve
```

Sans le binaire Symfony : `php -S 127.0.0.1:8000 -t public public/index.php`
