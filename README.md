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

## Lancer le projet (MAMP, XAMPP ou WAMP)

1. Placer le dossier du projet dans `htdocs` (MAMP, XAMPP) ou `www` (WAMP).
2. Démarrer les serveurs.
3. Ouvrir dans Google Chrome `http://localhost:8888/archiveCitation/` avec MAMP, ou `http://localhost/archiveCitation/` avec XAMPP et WAMP. Adapter le nom si le dossier s'appelle autrement.

**Aucun import à faire :** à la première ouverture du site, la base `archivecitation` et les tables `archiveCitation` et `comptes` sont créées. Elles sont ensuite visibles dans phpMyAdmin. Une base déjà présente n'est jamais modifiée ; pour repartir de zéro, la supprimer dans phpMyAdmin puis recharger le site.

La connexion utilise les réglages par défaut : utilisateur `root` sans mot de passe sur le port `3306` (XAMPP, WAMP), ou mot de passe `root` sur le port `8889` ou `3306` (MAMP). Avec d'autres réglages, adapter la liste `$connexions` dans `public/api/citations/index.php`.

## Sans serveur

Ouvrir `index.html` par double-clic. Les citations viennent alors de `public/citations.js`, pas de la base.

## Développer

- **Fonds d'écran :** ajouter l'image dans `public/images/fonds/`, puis son chemin dans la liste `fonds` de `public/afficher.js`.
- **Citations :** une citation ajoutée dans la base apparaît sur le site servi par Apache. Pour le double-clic, il faut aussi l'ajouter dans `public/citations.js`.
- **Base de données :** après un changement de structure ou de données à partager, mettre à jour `database/archivecitation.sql` (onglet **Exporter** de phpMyAdmin).
