# Archive de citations

## Lancer le projet en local (WAMP, MAMP ou XAMPP)

1. Placer le dossier du projet dans `www` (WAMP) ou `htdocs` (MAMP, XAMPP). PHP 8.1 minimum.
2. Démarrer les serveurs (Apache et MySQL/MariaDB).
3. Ouvrir `http://localhost/archiveCitation/` dans Google Chrome (avec MAMP, souvent `http://localhost:8888/archiveCitation/`). Adapter le nom si le dossier s'appelle autrement.

À la première ouverture, si la base `archivecitation` n'existe pas, le site la charge depuis `database/archivecitation-demo.sql`. Elle est ensuite visible dans phpMyAdmin. Une base déjà présente n'est jamais modifiée : pour repartir de zéro, la supprimer dans phpMyAdmin puis recharger le site.

## La base

| Table | Contenu |
|---|---|
| `comptes` | comptes, avec le rôle `utilisateur` ou `admin` et la date de création |
| `archiveCitation` | citations, reliées à leur créateur par `id_compte` |

(Sous Windows, phpMyAdmin peut afficher les noms de tables en minuscules.)

## Se connecter (démonstration locale)

| Pseudo | Rôle |
|---|---|
| `Mitsoul` | administrateur |
| `jujlorl` | administrateur |

Mot de passe de démonstration, identique pour tous les comptes du fichier : `demo-ff6a601b`

Une fois connecté en administrateur, le lien **Administration** apparaît sur le site.

Ce mot de passe est public et ne sert qu'en local. Les noms, prénoms et mots de passe des vrais comptes ne sont pas dans le dépôt. Ne jamais l'utiliser sur le site en ligne.

Sur une base installée avant l’ajout du profil, exécuter une seule fois `database/ajout-date-creation.sql` dans phpMyAdmin.

## Connexion à la base

Les réglages par défaut de WAMP, MAMP et XAMPP sont essayés automatiquement (voir `public/api/base.php`).

## Mettre à jour le fichier de la base

Il ne se met pas à jour tout seul. Avant de publier un nouvel export, remplacer les noms, prénoms et mots de passe réels : le dépôt est public.
