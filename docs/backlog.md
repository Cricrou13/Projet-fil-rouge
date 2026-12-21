            InfinTime (version examen) — Backlog

Liste priorisée des fonctionnalités et des preuves du projet,
mise à jour au fil de l'avancement. Objectif : un périmètre
maîtrisé, défendable ligne par ligne devant le jury.

Fait

- Inscription et connexion client et artisan (appels API uniformisés,
      fonction centralisée côté front)
- Dépôt nettoyé : code mort supprimé, vendor/ et .env hors Git,
      .gitignore à la racine, README d'installation
- Schéma SQL versionné et rejouable (8 tables), MCD et MLD alignés
      sur la base réelle
- Disponibilités récurrentes (jour de semaine + plage horaire) et
      exclusivité client/artisan garantie en base (déclencheurs + contrainte
      sur le rôle)
- Modèles PHP en lecture, testés un par un : Artisan, Client,
      Prestation, Disponibilite, RendezVous (dont contrôle de chevauchement
      existsOverlap, rendez-vous annulés ignorés), Concerner (prix figé
      à la réservation), Devis
- Fusion de la branche Models dans Developpement
- Données de démonstration rejouables sans doublons (seed.sql),
      comptes de démonstration documentés dans le README
- Recréation de la base depuis zéro documentée dans le README
      (schema.sql puis seed.sql)

À faire — janvier 2027

- Prestations et artisans en vraies données : contrôleurs, routes,
      suppression des données fictives sur l'accueil, la recherche et
      l'espace pro
- Rendez-vous de bout en bout : demande côté client avec vérification
      du créneau côté serveur, agenda pro et tableau de bord en vraies
      données, statuts (en attente, confirmé, annulé, terminé)
- Sécurité et rôles : sessions PHP, rôles vérifiés côté serveur,
      mots de passe hachés, validation des entrées, protection XSS,
      CORS restreint au front

À faire — preuves pour le dossier

- Dictionnaire des données (à générer depuis le schéma SQL à jour
      du dépôt, pas depuis une ancienne copie locale)
- Tests d'accessibilité documentés (dont aria-label)
- Étude de déploiement (compétence 8)
- Dossier professionnel complété avec des exemples réels du projet
- Matrice de tests manuelle des parcours et des erreurs attendues

Gel et présentation

Gel des fonctionnalités fin janvier 2027 : corrections de bugs
      uniquement ensuite
- Support de présentation et scénario de démo chronométré, avec plan B
- Répétitions à voix haute et questions de jury simulées

Examen : mercredi 10 février 2027 à Ramonville-Saint-Agné
      (écrit 8h15, oral 15h15)

Hors périmètre examen (assumé)

Paiement en ligne, avis clients, synchronisation Google Calendar et
multi-employés sont repoussés à la version personnelle d'InfinTime :
pour l'examen, mieux vaut un parcours principal petit, fini et
défendable ligne par ligne.