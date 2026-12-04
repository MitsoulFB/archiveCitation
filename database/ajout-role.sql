-- Ancienne base uniquement. Si les comptes sont déjà dans archivecitation_comptes, choisir cette base.
-- Interface d'administration : à exécuter UNE seule fois par base,
-- dans phpMyAdmin (base archivecitation, onglet SQL).
ALTER TABLE comptes
  ADD COLUMN role ENUM('utilisateur', 'admin') NOT NULL DEFAULT 'utilisateur';

-- Puis donner le rôle admin à un compte (remplacer VOTRE_PSEUDO) :
-- UPDATE comptes SET role = 'admin' WHERE pseudo = 'VOTRE_PSEUDO';
