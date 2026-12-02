-- Base archivecitation (export de démonstration).
-- Même structure, mêmes citations, mêmes pseudos et rôles que la base en ligne.
-- Noms, prénoms et mots de passe des vrais comptes remplacés : voir LISEZMOI.md.
-- Réservé au travail en local : ne pas importer sur le serveur en ligne.

CREATE DATABASE IF NOT EXISTS `archivecitation` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `archivecitation`;
SET NAMES utf8mb4;

CREATE TABLE `comptes` (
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
  CONSTRAINT `fk_citation_compte` FOREIGN KEY (`id_compte`) REFERENCES `comptes` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `comptes` (`id`, `pwd_compte`, `nom`, `prenom`, `pseudo`, `role`, `date_creation`) VALUES
(1, '$2y$10$Z5C/qizqOQhZ9/OKvsV.NuzGz1bmhnl1CnTVYLGTyfsIdjq.PqspO', 'Einstein', 'Albert', 'albert_e', 'utilisateur', '2026-12-02 20:36:58'),
(2, '$2y$10$biL6UCgDefUWHZ.KppZJWOfvcscpnUT.4l0WIgIT5Z91nD4Odf3IG', 'Hugo', 'Victor', 'victor_h', 'utilisateur', '2026-12-02 20:36:58'),
(3, '$2y$10$xHgllgIro71ciNqsMi4lW.mMKr9Wny5sgENfCC8R.O2ezUSoYZRy.', 'Curie', 'Marie', 'marie_c', 'utilisateur', '2026-12-02 20:36:58'),
(4, '$2y$10$2sOEJ6pWdc0wOES0P4444eNRCGnEF2aVAAkwKLyiuDW6FHNHvGf7O', 'Exemple', 'Compte', 'Mitsoul', 'admin', '2026-12-02 20:36:58'),
(5, '$2y$10$.73QjzkgMSBt5SKqeOw1Ze.cX1AAEbkE4BL79.LnX36XpObPPm2bO', 'Exemple', 'Compte', 'jujlorl', 'admin', '2026-12-02 20:36:58');

INSERT INTO `archiveCitation` (`id`, `author`, `creator`, `citation`, `id_compte`) VALUES
(1, 'Albert Einstein', 'albert_e', 'La vie, c’est comme une bicyclette, il faut avancer pour ne pas perdre l’équilibre.', 1),
(2, 'Victor Hugo', 'victor_h', 'Même la nuit la plus sombre prendra fin et le soleil se lèvera.', 2),
(3, 'Marie Curie', 'marie_c', 'Dans la vie, rien n’est à craindre, tout est à comprendre.', 3),
(4, 'La NASA', 'jujlorl', 'D’un point de vue aérodynamique, il est prouvé qu’en raison de sa taille et de son poids, une abeille ne peut pas voler. Mais l’abeille, elle, ne le sait pas', 5);
