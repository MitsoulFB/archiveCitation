# archiveCitation

Site qui affiche une citation (changement toutes les 15 s) sur un fond d'écran (changement toutes les 10 s). À tester avec Google Chrome.

## Contenu

| Chemin | Rôle |
|---|---|
| `public/index.html`, `style.css`, `afficher.js` | Page, mise en forme et fonctionnement |
| `public/citations.js` | Copie des citations, utilisée sans base de données |
| `public/api/citations/index.php` | Lit les citations dans la base |
| `public/images/fonds/` | Fonds d'écran |
| `database/archivecitation.sql` | Tables et données d'exemple |

## Voir le site simplement

Ouvrir `public/index.html` par double-clic. Les citations viennent alors de `citations.js`, pas de la base.

## Voir les tables dans phpMyAdmin

1. Démarrer MySQL/MariaDB et Apache (MAMP, XAMPP ou WAMP).
2. Ouvrir phpMyAdmin, onglet **Importer**.
3. Choisir `database/archivecitation.sql` et lancer l'import.

La base `archivecitation` et les tables `archiveCitation` et `comptes` sont créées.
**Attention :** réimporter le fichier remplace ces deux tables et leurs données.

## Faire lire la base au site

1. Copier le contenu de `public/` dans un dossier `archiveCitation` à la racine web : `htdocs` pour MAMP et XAMPP, `www` pour WAMP.
2. Ouvrir `http://localhost/archiveCitation/` (avec MAMP, le port par défaut est souvent 8888 : `http://localhost:8888/archiveCitation/`).

Le site essaie automatiquement les réglages par défaut : utilisateur `root` sans mot de passe sur le port `3306` (XAMPP, WAMP), puis mot de passe `root` sur le port `8889` ou `3306` (MAMP). Avec d'autres réglages, adapter la liste `$connexions` dans `public/api/citations/index.php`.

## Développer

- **Fonds d'écran :** ajouter l'image dans `public/images/fonds/`, puis son chemin dans la liste `fonds` de `public/afficher.js`.
- **Citations :** une citation ajoutée dans la base apparaît sur le site servi par Apache. Pour le double-clic, il faut aussi l'ajouter dans `public/citations.js`.
- **Base de données :** après un changement de structure ou de données à partager, mettre à jour `database/archivecitation.sql` (onglet **Exporter** de phpMyAdmin).
