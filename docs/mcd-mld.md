InfinTime — Modèle conceptuel et logique de données

Ce document décrit la base de données d'InfinTime. Il est cohérent avec le
schéma SQL versionné dans BackEnd/dataBase/schema.sql : toute évolution de
l'un doit être répercutée dans l'autre.

MCD — entités et relations

UTILISATEUR
Compte de connexion. L'attribut role vaut client ou artisan et
détermine le type de fiche associée.
Un utilisateur possède au plus une fiche ARTISAN (0,1).
Un utilisateur possède au plus une fiche CLIENT (0,1).
Les deux fiches sont mutuellement exclusives : un compte est soit client,
  soit artisan, jamais les deux. Cette règle est garantie en base par des
  déclencheurs, qui vérifient aussi la cohérence entre le rôle et la fiche.

ARTISAN
Fiche professionnelle d'un utilisateur artisan : établissement, métier,
SIRET, description et adresse.
Un artisan propose zéro ou plusieurs PRESTATIONS (0,N) : un artisan fraîchement inscrit peut ne pas encore avoir de prestation au catalogue.
Un artisan déclare zéro ou plusieurs DISPONIBILITÉS (0,N).
Un artisan reçoit zéro ou plusieurs RENDEZ-VOUS (0,N).
Un artisan reçoit zéro ou plusieurs DEMANDES DE DEVIS (0,N).

CLIENT
Fiche d'un utilisateur client : adresse de facturation.
Un client prend zéro ou plusieurs RENDEZ-VOUS (0,N).
Un client demande zéro ou plusieurs DEVIS (0,N).

PRESTATION
Service proposé par un artisan : libellé, description, tarif, durée estimée
(en minutes) et indicateur actif permettant de retirer une prestation du
catalogue sans la supprimer.

DISPONIBILITÉ
Plage horaire récurrente d'un artisan : un jour de semaine
(1 = lundi, 7 = dimanche, convention ISO) et une heure de début et de fin.
L'artisan déclare ses horaires habituels une seule fois ; l'application en
déduit les créneaux réservables.

RENDEZ-VOUS
Réservation d'un créneau par un client auprès d'un artisan : date et heure
de début et de fin, statut, remarque.
Un rendez-vous concerne une ou plusieurs PRESTATIONS, et une
  prestation peut apparaître dans plusieurs rendez-vous : relation
  plusieurs-à-plusieurs, portée par la table de liaison concerner.

DEVIS
Demande de devis d'un client auprès d'un artisan : date de la demande,
description, montant proposé et statut.

MLD — tables

Le # marque une clé étrangère. La clé primaire est le premier attribut,
sauf pour concerner où elle est composée des deux clés étrangères.

utilisateurs (Id_utilisateur, nom, prenom, email UNIQUE,
  mot_de_passe, telephone, date_creation, role)
Contrainte : role ∈ {client, artisan}.

artisans (id_artisan, nom_etablissement, metier, siret, description,
  adresse_etablissement, code_postal, ville, #Id_utilisateur UNIQUE,
  date_creation)

client (id_client, adresse_facturation, code_postal, ville,
  #Id_utilisateur UNIQUE)

prestations (id_prestation, libelle, description, tarif,
  duree_estimee, actif, #id_artisan)

disponibilites (id_disponibilite, jour_semaine, heure_debut,
  heure_fin, #id_artisan)
Contraintes : jour_semaine entre 1 et 7, heure_fin > heure_debut.

rendez_vous (id_rdv, date_heure_debut, date_heure_fin, statut,
  remarque, #id_artisan, #id_client)

concerner (#id_prestation, #id_rdv, prix_applique)
devis (id_devis, date_demande, description_demande,
  montant_propose, statut, #id_artisan, #id_client)

Règles de gestion garanties par la base
Unicité de l'email : deux comptes ne peuvent pas partager le même
   email (clé unique).

Une seule fiche par compte : la clé unique sur Id_utilisateur dans
   artisans et client interdit les fiches en double.

Exclusivité client/artisan : quatre déclencheurs (insertion et mise à
   jour, des deux côtés) interdisent d'avoir les deux fiches et vérifient
   que la fiche correspond au rôle du compte.

Prix figé : concerner.prix_applique conserve le prix de la
   prestation au moment de la réservation, même si le tarif du catalogue
   change ensuite.

Disponibilités cohérentes : jour de semaine valide et heure de fin
   postérieure à l'heure de début, par contraintes CHECK.