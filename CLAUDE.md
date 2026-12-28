# GameShelf

Boutique de jeux vidéo d'occasion en Symfony 7.4. Projet réalisé étape par étape en suivant
`guide-pas-a-pas.docx` (racine) et `docs/GameShelf - cahier des charges.html` (non versionné).

L'étudiant doit pouvoir expliquer et modifier chaque ligne. Objectif : aller vite ET comprendre.

## Règles pour tout le projet

1. Une seule étape du guide à la fois. Ne pas anticiper les suivantes.
2. Avant de coder : plan court (fichiers et commandes, rôle de chacun), puis attendre l'accord.
3. Commandes `make:*` et interactives : les donner avec les réponses à saisir, l'étudiant les lance.
4. Après le code : expliquer le trajet d'une requête et les choix non évidents, en citant
   fichiers et méthodes. Commenter seulement ce qui n'est pas évident.
5. En fin d'étape : faire vérifier les points « C'est terminé quand » dans le navigateur, puis
   poser les questions du guide UNE par UNE, dans la conversation. L'étudiant répond avec ses
   mots ; corriger jusqu'à ce que la réponse soit juste, puis la reformuler fidèlement (sans
   ajouter d'idée qu'il n'a pas exprimée) et l'écrire en bleu dans `guide-pas-a-pas.docx`,
   sous la question.
6. Commit seulement après accord, avec le message indiqué par le guide, puis push.
7. Erreur : cause racine, correction, comment la reconnaître.
8. L'étudiant remplit lui-même le mot de passe dans `.env.local` : ne pas le demander,
   ne pas l'afficher.

## Environnement

- Windows 11, PHP 8.3 (WampServer), Composer, Symfony CLI, sans Docker.
- Base : MariaDB 11.4.9 de WampServer, port 3307, base `gameshelf`.
- Serveur : `symfony serve`.
