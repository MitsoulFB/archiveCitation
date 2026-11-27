# archiveCitation

## Démarrer en local

Avec Docker et Docker Compose disponibles, ouvre un terminal dans le dossier téléchargé ou cloné et lance `./demarrer`. Sur Windows, utilise un terminal WSL avec l’intégration Docker activée.

- Site local — http://127.0.0.1:10003/
- phpMyAdmin local — http://127.0.0.1:10004/
- Connexion locale — utilisateur `citation`, mot de passe indiqué par `MARIADB_PASSWORD` dans le fichier privé `db.env`.

Au premier démarrage, MariaDB initialise le volume local avec les tables et données de `database/archivecitation.sql`. Les démarrages suivants conservent les modifications locales. Le site public est servi en HTTPS par le proxy du VPS. Chaque installation possède ses propres identifiants MariaDB.

Sur le VPS, `envoyer` exporte la base puis publie cet export et les fichiers du projet sur GitHub. Dans une copie existante, récupérer une nouvelle version de Git actualise le fichier SQL. L’import dans une base déjà remplie est une opération distincte pouvant remplacer des données. Un clone Git permet de récupérer les mises à jour avec `git pull --ff-only` depuis le dossier du projet.
