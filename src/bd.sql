CREATE DATABASE IF NOT EXISTS `exercice_revision_bd`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_0900_ai_ci;

USE `exercice_revision_bd`;
SET default_storage_engine=InnoDB;

-- Table des rôles des utilisateurs
CREATE TABLE `roles_utilisateurs` (
    `id` int NOT NULL AUTO_INCREMENT,
    `nom` varchar(255) NOT NULL,
    PRIMARY KEY (`id`)
);

INSERT INTO `roles_utilisateurs` (`id`, `nom`) VALUES
    (1, 'client'),
    (2, 'vendeur');

-- Table des utilisateurs
CREATE TABLE `utilisateurs` (
    `id` int NOT NULL AUTO_INCREMENT,
    `nom` varchar(45) NOT NULL,
    `mot_de_passe` varchar(255) NOT NULL,
    `email` varchar(255) DEFAULT NULL,
    `image` varchar(2048) DEFAULT NULL,
    `roles_utilisateurs_id` int NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`roles_utilisateurs_id`) REFERENCES `roles_utilisateurs`(`id`),
    UNIQUE (`nom`)
);

INSERT INTO `utilisateurs` (`id`, `nom`, `mot_de_passe`, `roles_utilisateurs_id`) VALUES
    (1, 'vendeur1', '$2y$10$OGiU3BxumEMXlaaBkWFggOJk5FqsgnLn3S7E5TrJJ.eo.CkGCVa4.', 2), -- Mot de passe: 123456
    (2, 'vendeur2', '$2y$10$ZriBCTa91Wo1Wx05YFs0V.BL38xWUPhWkJaBmfHltYmW0gAvjP7tW', 2), -- Mot de passe: 123456
    (3, 'client1', '$2y$10$vVhdVrLbJBwATu7G5qL5tu2.qsoX40kqwniiEYbLnD.ugq3/AkwA.', 1), -- Mot de passe: 123456
    (4, 'client2', '$2y$10$oW6/75/.p73UicZHtkvpUOzuoGVPmMk70yEYU.UqfhDKF3W4BhM6C', 1), -- Mot de passe: 123456
    (5, 'client3', '$2y$10$RjNWmWipUE5yTygNnvJkbepm5GbHl6ouJHF0weSIhbj5ujgMPydMy', 1); -- Mot de passe: 123456

-- Table des statuts des commandes
CREATE TABLE `statuts_commandes` (
    `id` int NOT NULL AUTO_INCREMENT,
    `nom` varchar(255) NOT NULL,
    PRIMARY KEY (`id`)
);

INSERT INTO `statuts_commandes` (`id`, `nom`) VALUES
    (1, 'En attente'),
    (2, 'Approuvée'),
    (3, 'Rejetée'),
    (4, 'En cours de traitement'),
    (5, 'Livrée');

-- Table des commandes
CREATE TABLE `commandes` (
    `id` int NOT NULL AUTO_INCREMENT,
    `titre` varchar(255) NOT NULL,
    `description` text NOT NULL,
    `date_ajout` datetime NOT NULL DEFAULT NOW(),
    `date_modification` datetime NOT NULL DEFAULT NOW() ON UPDATE NOW(),
    `vendeurs_utilisateurs_id` int NOT NULL,
    `clients_utilisateurs_id` int NOT NULL,
    `statuts_commandes_id` int NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`vendeurs_utilisateurs_id`) REFERENCES `utilisateurs`(`id`),
    FOREIGN KEY (`clients_utilisateurs_id`) REFERENCES `utilisateurs`(`id`),
    FOREIGN KEY (`statuts_commandes_id`) REFERENCES `statuts_commandes`(`id`)
);

INSERT INTO `commandes` (`id`, `titre`, `description`, `date_ajout`, `vendeurs_utilisateurs_id`, `clients_utilisateurs_id`, `statuts_commandes_id`) VALUES
    (1, 'Commande 1', 'Description 1', ADDTIME(NOW(), '-17:55:21'), 1, 3, 1),
    (2, 'Commande 2', 'Description 2', ADDTIME(NOW(), '-42:24:05'), 1, 4, 2),
    (3, 'Commande 3', 'Description 3', ADDTIME(NOW(), '-69:32:42'), 2, 5, 3),
    (4, 'Commande 4', 'Description 4', ADDTIME(NOW(), '-73:08:42'), 2, 3, 4),
    (5, 'Commande 5', 'Description 5', ADDTIME(NOW(), '-112:44:14'), 1, 4, 5);

-- Table des fichiers associés aux commandes
CREATE TABLE `fichiers_commandes` (
    `id` int NOT NULL AUTO_INCREMENT,
    `nom_fichier` varchar(255) NOT NULL,
    `chemin_fichier` varchar(255) NOT NULL,
    `commandes_id` int NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`commandes_id`) REFERENCES `commandes`(`id`)
);

INSERT INTO `fichiers_commandes` (`id`, `nom_fichier`, `chemin_fichier`, `commandes_id`) VALUES
    (1, 'commande1_fichier1.txt', 'televersements/commande1_fichier1.txt', 1),
    (2, 'commande1_image2.png', 'televersements/commande1_image2.png', 1),
    (3, 'commande2_document3.pdf', 'televersements/commande2_document3.pdf', 2),
    (4, 'commande3_fichier4.docx', 'televersements/commande3_fichier4.docx', 3);