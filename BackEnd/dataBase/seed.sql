-- InfinTime — Données de démonstration
-- À exécuter après schema.sql. Rejouable : chaque insertion
-- vérifie l'existence avant d'ajouter, donc aucun doublon
-- si le fichier est exécuté plusieurs fois.
--
-- Comptes de démonstration (mot de passe : Demo1234!) :
--   artisan : demo.artisan@infintime.test
--   client  : demo.client@infintime.test

USE `infintime`;

-- ------------------------------------------------------------
-- 1. Comptes utilisateurs de démonstration.
-- L'email est unique : en cas de réexécution, la ligne est
-- mise à jour au lieu d'être dupliquée.
-- ------------------------------------------------------------
INSERT INTO `utilisateurs`
  (nom, prenom, email, mot_de_passe, telephone, date_creation, role)
VALUES
  ('Demo', 'Artisan', 'demo.artisan@infintime.test',
   '$2y$12$JTJcUEjymOeZyETuiws1r.1/c.WVJw0yV48SF1AseobevtAdpblDi',
   '0600000001', NOW(), 'artisan'),
  ('Demo', 'Client', 'demo.client@infintime.test',
   '$2y$12$JTJcUEjymOeZyETuiws1r.1/c.WVJw0yV48SF1AseobevtAdpblDi',
   '0600000002', NOW(), 'client')
AS compte
ON DUPLICATE KEY UPDATE
  nom = compte.nom,
  prenom = compte.prenom,
  mot_de_passe = compte.mot_de_passe,
  telephone = compte.telephone,
  role = compte.role;

-- Récupérer les identifiants, qu'ils viennent d'être créés ou non.
SET @id_utilisateur_artisan = (
  SELECT Id_utilisateur FROM `utilisateurs`
  WHERE email = 'demo.artisan@infintime.test'
);
SET @id_utilisateur_client = (
  SELECT Id_utilisateur FROM `utilisateurs`
  WHERE email = 'demo.client@infintime.test'
);

-- ------------------------------------------------------------
-- 2. Fiche artisan et fiche client.
-- Id_utilisateur est unique dans chaque table : même principe,
-- mise à jour si la fiche existe déjà.
-- ------------------------------------------------------------
INSERT INTO `artisans`
  (nom_etablissement, metier, siret, description,
   adresse_etablissement, code_postal, ville, Id_utilisateur)
VALUES
  ('Électricité Démo', 'Électricien', '12345678901234',
   'Artisan de démonstration InfinTime.',
   '1 rue de la Démonstration', '31000', 'Toulouse',
   @id_utilisateur_artisan)
AS fiche
ON DUPLICATE KEY UPDATE
  nom_etablissement = fiche.nom_etablissement,
  metier = fiche.metier,
  description = fiche.description,
  ville = fiche.ville;

INSERT INTO `client`
  (adresse_facturation, code_postal, ville, Id_utilisateur)
VALUES
  ('2 rue de la Démonstration', '31000', 'Toulouse',
   @id_utilisateur_client)
AS fiche
ON DUPLICATE KEY UPDATE
  adresse_facturation = fiche.adresse_facturation,
  code_postal = fiche.code_postal,
  ville = fiche.ville;

SET @id_artisan = (
  SELECT id_artisan FROM `artisans`
  WHERE Id_utilisateur = @id_utilisateur_artisan
);
SET @id_client = (
  SELECT id_client FROM `client`
  WHERE Id_utilisateur = @id_utilisateur_client
);

-- ------------------------------------------------------------
-- 3. Prestations de l'artisan de démonstration.
-- Pas de clé unique sur le libellé : on n'insère que si la
-- prestation n'existe pas déjà pour cet artisan.
-- ------------------------------------------------------------
INSERT INTO `prestations`
  (libelle, description, tarif, duree_estimee, actif, id_artisan)
SELECT 'Diagnostic électrique & sécurité',
       'Contrôle complet de l''installation électrique.',
       95.00, 60, 1, @id_artisan
WHERE NOT EXISTS (
  SELECT 1 FROM `prestations`
  WHERE id_artisan = @id_artisan
    AND libelle = 'Diagnostic électrique & sécurité'
);

INSERT INTO `prestations`
  (libelle, description, tarif, duree_estimee, actif, id_artisan)
SELECT 'Remplacement de tableau électrique',
       'Dépose de l''ancien tableau et pose d''un tableau aux normes.',
       890.00, 240, 1, @id_artisan
WHERE NOT EXISTS (
  SELECT 1 FROM `prestations`
  WHERE id_artisan = @id_artisan
    AND libelle = 'Remplacement de tableau électrique'
);

-- ------------------------------------------------------------
-- 4. Disponibilités hebdomadaires : lundi et mercredi matin.
-- Convention du schéma : 1 = lundi, 7 = dimanche.
-- ------------------------------------------------------------
INSERT INTO `disponibilites`
  (jour_semaine, heure_debut, heure_fin, id_artisan)
SELECT 1, '09:00:00', '12:00:00', @id_artisan
WHERE NOT EXISTS (
  SELECT 1 FROM `disponibilites`
  WHERE id_artisan = @id_artisan
    AND jour_semaine = 1 AND heure_debut = '09:00:00'
);

INSERT INTO `disponibilites`
  (jour_semaine, heure_debut, heure_fin, id_artisan)
SELECT 3, '09:00:00', '12:00:00', @id_artisan
WHERE NOT EXISTS (
  SELECT 1 FROM `disponibilites`
  WHERE id_artisan = @id_artisan
    AND jour_semaine = 3 AND heure_debut = '09:00:00'
);

-- ------------------------------------------------------------
-- 5. Rendez-vous de démonstration : le prochain lundi à 9 h,
-- dans la plage de disponibilité déclarée ci-dessus.
-- La date est calculée à l'exécution pour rester dans le futur.
-- ------------------------------------------------------------
SET @debut_rdv = TIMESTAMP(
  DATE_ADD(CURDATE(),
    INTERVAL (MOD(9 - DAYOFWEEK(CURDATE()) - 1, 7) + 1) DAY),
  '09:00:00'
);

INSERT INTO `rendez_vous`
  (date_heure_debut, date_heure_fin, statut, remarque,
   id_artisan, id_client)
SELECT @debut_rdv, DATE_ADD(@debut_rdv, INTERVAL 1 HOUR),
       'confirme', 'Rendez-vous de démonstration',
       @id_artisan, @id_client
WHERE NOT EXISTS (
  SELECT 1 FROM `rendez_vous`
  WHERE id_artisan = @id_artisan
    AND id_client = @id_client
    AND date_heure_debut = @debut_rdv
);

SET @id_rdv = (
  SELECT id_rdv FROM `rendez_vous`
  WHERE id_artisan = @id_artisan
    AND id_client = @id_client
    AND date_heure_debut = @debut_rdv
);

-- Lier le rendez-vous à la prestation, prix figé à la réservation.
-- La clé primaire composée rend INSERT IGNORE suffisant ici.
INSERT IGNORE INTO `concerner` (id_prestation, id_rdv, prix_applique)
SELECT id_prestation, @id_rdv, tarif
FROM `prestations`
WHERE id_artisan = @id_artisan
  AND libelle = 'Diagnostic électrique & sécurité';

-- ------------------------------------------------------------
-- 6. Demande de devis de démonstration, en attente.
-- ------------------------------------------------------------
INSERT INTO `devis`
  (date_demande, description_demande, montant_propose,
   statut, id_artisan, id_client)
SELECT CURDATE(), 'Diagnostic électrique complet du logement',
       95.00, 'en_attente', @id_artisan, @id_client
WHERE NOT EXISTS (
  SELECT 1 FROM `devis`
  WHERE id_artisan = @id_artisan
    AND id_client = @id_client
    AND description_demande = 'Diagnostic électrique complet du logement'
);