-- InfinTime — Schéma de la base de données
-- Projet d'examen développeur web et web mobile (PHP POO, architecture MVC)
--
-- Ce fichier recrée la base `infintime` et ses 8 tables depuis zéro.
-- Il ne contient aucune donnée : les comptes de démonstration seront
-- ajoutés par un fichier séparé.
--
-- Utilisation (HeidiSQL ou ligne de commande MySQL) :
--   mysql -u root -p < schema.sql
-- ou, dans HeidiSQL : Fichier > Exécuter un fichier SQL.

CREATE DATABASE IF NOT EXISTS `infintime`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_0900_ai_ci;

USE `infintime`;

-- Les tables sont créées dans l'ordre des dépendances :
-- une table référencée par une clé étrangère est créée avant
-- celle qui la référence.

-- ------------------------------------------------------------
-- utilisateurs : comptes de connexion (clients et artisans).
-- Le rôle distingue les deux profils ; la fiche détaillée est
-- dans `client` ou `artisans`.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `Id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `date_creation` datetime NOT NULL,
  `role` varchar(50) NOT NULL,
  PRIMARY KEY (`Id_utilisateur`),
  UNIQUE KEY `email` (`email`),
  CONSTRAINT `chk_utilisateurs_role` CHECK (`role` IN ('client', 'artisan'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------------------------------------------------
-- artisans : fiche professionnelle d'un utilisateur artisan.
-- Un utilisateur ne peut avoir qu'une seule fiche artisan
-- (clé unique sur Id_utilisateur).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `artisans` (
  `id_artisan` int NOT NULL AUTO_INCREMENT,
  `nom_etablissement` varchar(100) NOT NULL,
  `metier` varchar(50) NOT NULL DEFAULT 'default',
  `siret` varchar(50) NOT NULL,
  `description` varchar(255) NOT NULL,
  `adresse_etablissement` varchar(255) NOT NULL,
  `code_postal` varchar(10) NOT NULL,
  `ville` varchar(100) NOT NULL,
  `Id_utilisateur` int NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_artisan`),
  UNIQUE KEY `Id_utilisateur` (`Id_utilisateur`),
  CONSTRAINT `artisans_ibfk_1` FOREIGN KEY (`Id_utilisateur`)
    REFERENCES `utilisateurs` (`Id_utilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------------------------------------------------
-- client : fiche d'un utilisateur client (adresse de facturation).
-- Un utilisateur ne peut avoir qu'une seule fiche client, et les
-- déclencheurs plus bas interdisent d'être à la fois client et artisan.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `client` (
  `id_client` int NOT NULL AUTO_INCREMENT,
  `adresse_facturation` varchar(255) NOT NULL,
  `code_postal` varchar(10) NOT NULL,
  `ville` varchar(100) NOT NULL,
  `Id_utilisateur` int NOT NULL,
  PRIMARY KEY (`id_client`),
  UNIQUE KEY `Id_utilisateur` (`Id_utilisateur`),
  CONSTRAINT `client_ibfk_1` FOREIGN KEY (`Id_utilisateur`)
    REFERENCES `utilisateurs` (`Id_utilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------------------------------------------------
-- prestations : services proposés par un artisan, avec tarif
-- et durée estimée (en minutes).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `prestations` (
  `id_prestation` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `tarif` decimal(15,2) NOT NULL,
  `duree_estimee` int NOT NULL,
  `actif` tinyint NOT NULL DEFAULT 1,
  `id_artisan` int NOT NULL,
  PRIMARY KEY (`id_prestation`),
  KEY `id_artisan` (`id_artisan`),
  CONSTRAINT `prestations_ibfk_1` FOREIGN KEY (`id_artisan`)
    REFERENCES `artisans` (`id_artisan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------------------------------------------------
-- disponibilites : plages horaires pendant lesquelles un
-- artisan peut recevoir des rendez-vous.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `disponibilites` (
  `id_disponibilite` int NOT NULL AUTO_INCREMENT,
  `jour_semaine` int NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `id_artisan` int NOT NULL,
  PRIMARY KEY (`id_disponibilite`),
  KEY `id_artisan` (`id_artisan`),
  CONSTRAINT `disponibilites_ibfk_1` FOREIGN KEY (`id_artisan`)
    REFERENCES `artisans` (`id_artisan`),
  CONSTRAINT `chk_dispo_jour` CHECK (`jour_semaine` BETWEEN 1 AND 7),
  CONSTRAINT `chk_dispo_horaires` CHECK (`heure_fin` > `heure_debut`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------------------------------------------------
-- rendez_vous : réservation d'un créneau par un client
-- auprès d'un artisan.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `rendez_vous` (
  `id_rdv` int NOT NULL AUTO_INCREMENT,
  `date_heure_debut` datetime NOT NULL,
  `date_heure_fin` datetime NOT NULL,
  `statut` varchar(50) NOT NULL,
  `remarque` varchar(255) NOT NULL,
  `id_artisan` int NOT NULL,
  `id_client` int NOT NULL,
  PRIMARY KEY (`id_rdv`),
  KEY `id_artisan` (`id_artisan`),
  KEY `id_client` (`id_client`),
  CONSTRAINT `rendez_vous_ibfk_1` FOREIGN KEY (`id_artisan`)
    REFERENCES `artisans` (`id_artisan`),
  CONSTRAINT `rendez_vous_ibfk_2` FOREIGN KEY (`id_client`)
    REFERENCES `client` (`id_client`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------------------------------------------------
-- concerner : table de liaison entre un rendez-vous et les
-- prestations choisies. Le prix appliqué est figé au moment
-- de la réservation, même si le tarif de la prestation change ensuite.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `concerner` (
  `id_prestation` int NOT NULL,
  `id_rdv` int NOT NULL,
  `prix_applique` decimal(15,2) NOT NULL,
  PRIMARY KEY (`id_prestation`, `id_rdv`),
  KEY `id_rdv` (`id_rdv`),
  CONSTRAINT `concerner_ibfk_1` FOREIGN KEY (`id_prestation`)
    REFERENCES `prestations` (`id_prestation`),
  CONSTRAINT `concerner_ibfk_2` FOREIGN KEY (`id_rdv`)
    REFERENCES `rendez_vous` (`id_rdv`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------------------------------------------------
-- devis : demande de devis d'un client auprès d'un artisan.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `devis` (
  `id_devis` int NOT NULL AUTO_INCREMENT,
  `date_demande` date NOT NULL,
  `description_demande` varchar(255) NOT NULL,
  `montant_propose` decimal(15,2) NOT NULL,
  `statut` varchar(50) NOT NULL,
  `id_artisan` int NOT NULL,
  `id_client` int NOT NULL,
  PRIMARY KEY (`id_devis`),
  KEY `id_artisan` (`id_artisan`),
  KEY `id_client` (`id_client`),
  CONSTRAINT `devis_ibfk_1` FOREIGN KEY (`id_artisan`)
    REFERENCES `artisans` (`id_artisan`),
  CONSTRAINT `devis_ibfk_2` FOREIGN KEY (`id_client`)
    REFERENCES `client` (`id_client`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------------------------------------------------
-- Déclencheurs d'exclusivité et de cohérence du rôle :
-- un compte ne peut pas être à la fois client et artisan,
-- et sa fiche doit correspondre à son rôle.
-- DROP IF EXISTS rend le fichier rejouable sans erreur.
-- ------------------------------------------------------------
DROP TRIGGER IF EXISTS `client_exclusivite_insert`;
DROP TRIGGER IF EXISTS `client_exclusivite_update`;
DROP TRIGGER IF EXISTS `artisan_exclusivite_insert`;
DROP TRIGGER IF EXISTS `artisan_exclusivite_update`;

DELIMITER //
CREATE TRIGGER `client_exclusivite_insert` BEFORE INSERT ON `client`
FOR EACH ROW
BEGIN
  IF (SELECT COUNT(*) FROM `artisans` WHERE `Id_utilisateur` = NEW.`Id_utilisateur`) > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Ce compte a deja une fiche artisan : il ne peut pas aussi etre client.';
  END IF;
  IF (SELECT `role` FROM `utilisateurs` WHERE `Id_utilisateur` = NEW.`Id_utilisateur`) <> 'client' THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Le role du compte ne correspond pas a une fiche client.';
  END IF;
END//

CREATE TRIGGER `client_exclusivite_update` BEFORE UPDATE ON `client`
FOR EACH ROW
BEGIN
  IF (SELECT COUNT(*) FROM `artisans` WHERE `Id_utilisateur` = NEW.`Id_utilisateur`) > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Ce compte a deja une fiche artisan : il ne peut pas aussi etre client.';
  END IF;
  IF (SELECT `role` FROM `utilisateurs` WHERE `Id_utilisateur` = NEW.`Id_utilisateur`) <> 'client' THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Le role du compte ne correspond pas a une fiche client.';
  END IF;
END//

CREATE TRIGGER `artisan_exclusivite_insert` BEFORE INSERT ON `artisans`
FOR EACH ROW
BEGIN
  IF (SELECT COUNT(*) FROM `client` WHERE `Id_utilisateur` = NEW.`Id_utilisateur`) > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Ce compte a deja une fiche client : il ne peut pas aussi etre artisan.';
  END IF;
  IF (SELECT `role` FROM `utilisateurs` WHERE `Id_utilisateur` = NEW.`Id_utilisateur`) <> 'artisan' THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Le role du compte ne correspond pas a une fiche artisan.';
  END IF;
END//

CREATE TRIGGER `artisan_exclusivite_update` BEFORE UPDATE ON `artisans`
FOR EACH ROW
BEGIN
  IF (SELECT COUNT(*) FROM `client` WHERE `Id_utilisateur` = NEW.`Id_utilisateur`) > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Ce compte a deja une fiche client : il ne peut pas aussi etre artisan.';
  END IF;
  IF (SELECT `role` FROM `utilisateurs` WHERE `Id_utilisateur` = NEW.`Id_utilisateur`) <> 'artisan' THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Le role du compte ne correspond pas a une fiche artisan.';
  END IF;
END//
DELIMITER ;
