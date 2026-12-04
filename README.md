# Archive de citations

Site qui fait défiler des citations, avec une page qui les liste toutes, des comptes utilisateurs, un profil et une interface d'administration.

## Technologies

- **Interface** : HTML, CSS, JavaScript (sans framework)
- **Serveur** : PHP 8.1 minimum (mysqli), sessions PHP
- **Base de données** : MySQL / MariaDB

## Lancer le projet avec WampServer

1. Copier le dossier dans `C:\wamp64\www\` sous le nom `archiveCitation`.
2. Démarrer WampServer.
3. Ouvrir `http://localhost/archiveCitation/` dans Google Chrome.

La base du dépôt (`database/archivecitation-demo.sql`, avec ses comptes et ses citations) est importée automatiquement à la première ouverture.

## Compte administrateur

Pseudo : `admintest` — mot de passe : `test-fe367e6a`

## Comment ça marche

L'accueil fait défiler les citations ; le bouton **Toutes les citations** les affiche toutes sur une seule page, sans connexion.

Les pages en JavaScript interrogent les fichiers PHP de `public/api/`, qui lisent et écrivent dans la base. Un utilisateur connecté publie des citations et voit son profil ; un administrateur gère les citations et les comptes.

## Arborescence

```
archiveCitation/
├── index.html                    redirige vers public/
├── README.md                     ce document
├── .gitignore                    fichiers exclus de Git
├── database/
│   ├── archivecitation-demo.sql  base complète avec données de démonstration
│   ├── ajout-role.sql            mise à jour d'une ancienne base : rôles
│   └── ajout-date-creation.sql   mise à jour d'une ancienne base : date des comptes
└── public/
    ├── index.html                page d'accueil
    ├── toutes.html               page avec toutes les citations
    ├── toutes.js                 chargement de la liste complète
    ├── toutes.css                style de la liste
    ├── style.css                 style commun et page d'accueil
    ├── afficher.js               défilement des citations et des fonds
    ├── citations.js              citations de secours si la base ne répond pas
    ├── authentification.js       connexion, inscription, profil, publication
    ├── admin.html                page d'administration
    ├── admin.css                 style de l'administration
    ├── admin.js                  actions de l'administration
    ├── images/fonds/             4 images de fond
    └── api/
        ├── base.php              connexion à la base et création automatique
        ├── citations/
        │   ├── index.php         liste des citations
        │   └── publier.php       publication d'une citation
        ├── comptes/
        │   ├── _commun.php       sessions et réponses JSON
        │   ├── inscription.php   création de compte
        │   ├── connexion.php     connexion
        │   ├── deconnexion.php   déconnexion
        │   ├── session.php       indique qui est connecté
        │   └── profil.php        informations et citations du compte
        └── admin/
            ├── _verifier-admin.php     contrôle d'accès administrateur
            ├── citations.php           liste des citations et créateurs
            ├── supprimer-citation.php  suppression d'une citation
            ├── comptes.php             liste des comptes
            ├── modifier-role.php       changement de rôle
            └── supprimer-compte.php    suppression d'un compte
```
