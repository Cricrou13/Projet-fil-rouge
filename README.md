# InfinTime

Plateforme de gestion de rendez-vous pour entrepreneurs et artisans :
l'artisan pilote son agenda et ses prestations, le client cherche un
artisan et prend rendez-vous.

Projet fil rouge de formation développeur web et web mobile.
Contraintes techniques : PHP en programmation orientée objet,
architecture MVC.

## Technologies

- Front-end : React (Vite), SCSS, React Router
- Back-end : PHP, architecture MVC maison (routeur, contrôleurs, modèles)
- Base de données : MySQL, accès PDO avec requêtes préparées

## Structure du projet

    BackEnd/
    ├── public/index.php        point d'entrée unique, le routeur
    └── src/
        ├── Config/             connexion à la base de données
        ├── Controllers/        reçoit la requête, renvoie la réponse JSON
        └── Models/             requêtes SQL
    FrontEnd/
    └── src/
        ├── pages/              écrans publics et espace pro
        ├── components/         composants réutilisables
        └── config/api.js       point d'entrée unique des appels API

## Installation

Prérequis : Laragon (pour MySQL), PHP 8.1+, Composer, Node.js.

1. Cloner le dépôt et se placer sur la branche de travail :

       git clone https://github.com/Cricrou13/Projet-fil-rouge.git
       cd Projet-fil-rouge
       git checkout Developpement

2. Installer les dépendances du back-end :

       cd BackEnd
       composer install

3. Créer le fichier BackEnd/.env avec les accès à la base :

       DATABASE_HOST=127.0.0.1
       DATABASE_PORT=3306
       DATABASE_NAME=infintime
       DATABASE_USERNAME=root
       DATABASE_PASSWORD=

4. Installer les dépendances du front-end :

       cd ../FrontEnd
       npm install

## Base de données

Démarrer MySQL depuis Laragon, puis créer la base `infintime`
dans HeidiSQL. Les identifiants de connexion sont à renseigner
dans `BackEnd/.env` (voir l'étape 3 de l'installation).

## Lancement en local

Terminal 1, le back-end :

    cd BackEnd
    php -S localhost:8000 -t public

Terminal 2, le front-end :

    cd FrontEnd
    npm run dev

L'application est alors accessible sur http://localhost:5173,
et l'API répond sur http://localhost:8000.

## État du projet

En cours de développement. Inscription et connexion fonctionnelles,
le reste des fonctionnalités est branché progressivement sur l'API.