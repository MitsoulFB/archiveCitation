-- Place les comptes dans une deuxième base. À exécuter UNE seule fois sur une ancienne base.
-- En local, le site le fait tout seul. Faire une sauvegarde avant.
CREATE DATABASE IF NOT EXISTS archivecitation_comptes CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
RENAME TABLE archivecitation.comptes TO archivecitation_comptes.comptes;
