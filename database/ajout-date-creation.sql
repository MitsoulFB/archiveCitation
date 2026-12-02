-- Profil utilisateur : à exécuter UNE seule fois sur une base existante,
-- dans phpMyAdmin (base archivecitation, onglet SQL).
-- Les comptes déjà créés gardent une date inconnue (NULL).
ALTER TABLE comptes ADD COLUMN date_creation DATETIME NULL;
ALTER TABLE comptes MODIFY date_creation DATETIME NULL DEFAULT CURRENT_TIMESTAMP;
