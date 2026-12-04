-- Bases archivecitation (citations) et archivecitation_comptes (comptes et rôles).
-- Base importée automatiquement en local à la première ouverture du site.
-- Noms, prénoms et mots de passe des vrais comptes remplacés : voir README.md.
-- Réservé au travail en local : ne pas importer sur le serveur en ligne.

CREATE DATABASE IF NOT EXISTS `archivecitation_comptes` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE DATABASE IF NOT EXISTS `archivecitation` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `archivecitation`;
SET NAMES utf8mb4;

CREATE TABLE `archivecitation_comptes`.`comptes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pwd_compte` varchar(255) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `pseudo` varchar(100) NOT NULL,
  `role` enum('utilisateur','admin') NOT NULL DEFAULT 'utilisateur',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pseudo` (`pseudo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `archiveCitation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `author` varchar(255) NOT NULL,
  `creator` varchar(255) NOT NULL,
  `citation` text NOT NULL,
  `id_compte` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_citation_compte` (`id_compte`),
  CONSTRAINT `fk_citation_compte` FOREIGN KEY (`id_compte`) REFERENCES `archivecitation_comptes`.`comptes` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `archivecitation_comptes`.`comptes` (`id`, `pwd_compte`, `nom`, `prenom`, `pseudo`, `role`, `date_creation`) VALUES
(1, '$2y$10$Z5C/qizqOQhZ9/OKvsV.NuzGz1bmhnl1CnTVYLGTyfsIdjq.PqspO', 'Einstein', 'Albert', 'albert_e', 'utilisateur', '2026-12-02 20:36:58'),
(2, '$2y$10$biL6UCgDefUWHZ.KppZJWOfvcscpnUT.4l0WIgIT5Z91nD4Odf3IG', 'Hugo', 'Victor', 'victor_h', 'utilisateur', '2026-12-02 20:36:58'),
(3, '$2y$10$xHgllgIro71ciNqsMi4lW.mMKr9Wny5sgENfCC8R.O2ezUSoYZRy.', 'Curie', 'Marie', 'marie_c', 'utilisateur', '2026-12-02 20:36:58'),
(4, '$2y$10$2sOEJ6pWdc0wOES0P4444eNRCGnEF2aVAAkwKLyiuDW6FHNHvGf7O', 'Exemple', 'Compte', 'Mitsoul', 'admin', '2026-12-02 20:36:58'),
(5, '$2y$10$.73QjzkgMSBt5SKqeOw1Ze.cX1AAEbkE4BL79.LnX36XpObPPm2bO', 'Exemple', 'Compte', 'jujlorl', 'admin', '2026-12-02 20:36:58'),
(6, '$2y$10$V3WoZSv7S8PPLAjaXifKCuuoy/zZtFWmm1PZqYqc7.3wvYij09nDW', 'Test', 'Admin', 'admintest', 'admin', '2026-12-04 09:45:00');

INSERT INTO `archiveCitation` (`id`, `author`, `creator`, `citation`, `id_compte`) VALUES
(1, 'Albert Einstein', 'albert_e', 'La vie, c’est comme une bicyclette, il faut avancer pour ne pas perdre l’équilibre.', 1),
(2, 'Victor Hugo', 'victor_h', 'Même la nuit la plus sombre prendra fin et le soleil se lèvera.', 2),
(3, 'Marie Curie', 'marie_c', 'Dans la vie, rien n’est à craindre, tout est à comprendre.', 3),
(4, 'La NASA', 'jujlorl', 'D’un point de vue aérodynamique, il est prouvé qu’en raison de sa taille et de son poids, une abeille ne peut pas voler. Mais l’abeille, elle, ne le sait pas', 5),
(5, 'René Descartes', 'albert_e', 'Je pense, donc je suis.', 1),
(6, 'Blaise Pascal', 'victor_h', 'Le cœur a ses raisons que la raison ne connaît point.', 2),
(7, 'Jean de La Fontaine', 'marie_c', 'Rien ne sert de courir ; il faut partir à point.', 3),
(8, 'Pierre Corneille', 'Mitsoul', 'À vaincre sans péril, on triomphe sans gloire.', 4),
(9, 'François Rabelais', 'albert_e', 'Science sans conscience n’est que ruine de l’âme.', 1),
(10, 'Voltaire', 'victor_h', 'Il faut cultiver notre jardin.', 2),
(11, 'Antoine de Saint-Exupéry', 'marie_c', 'On ne voit bien qu’avec le cœur. L’essentiel est invisible pour les yeux.', 3),
(12, 'Jean-Jacques Rousseau', 'Mitsoul', 'L’homme est né libre, et partout il est dans les fers.', 4),
(13, 'Michel de Montaigne', 'albert_e', 'Chaque homme porte la forme entière de l’humaine condition.', 1),
(14, 'Nicolas Boileau', 'victor_h', 'Ce que l’on conçoit bien s’énonce clairement, et les mots pour le dire arrivent aisément.', 2),
(15, 'Victor Hugo', 'marie_c', 'Ceux qui vivent, ce sont ceux qui luttent.', 3),
(16, 'Charles Baudelaire', 'Mitsoul', 'Homme libre, toujours tu chériras la mer !', 4),
(17, 'Alphonse de Lamartine', 'albert_e', 'Un seul être vous manque, et tout est dépeuplé.', 1),
(18, 'Guillaume Apollinaire', 'victor_h', 'Vienne la nuit sonne l’heure, les jours s’en vont je demeure.', 2),
(19, 'Molière', 'marie_c', 'Il faut manger pour vivre et non pas vivre pour manger.', 3);
