<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class DisponibiliteModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->connect();
    }

     /**
     * Liste les disponibilités récurrentes d'un artisan.
     * jour_semaine suit la convention ISO : 1 = lundi, 7 = dimanche.
     * Attention au piège MySQL : DAYOFWEEK() compte 1 = dimanche,
     * donc côté PHP on utilisera date('N'), qui suit l'ISO.
     */

      public function findByArtisanId(int $idArtisan): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_disponibilite, jour_semaine, heure_debut, heure_fin, id_artisan
             FROM disponibilites
             WHERE id_artisan = :id_artisan
             ORDER BY jour_semaine ASC, heure_debut ASC'
        );
        $stmt->execute(['id_artisan' => $idArtisan]);

        return $stmt->fetchAll();
    }

    /**
     * Disponibilités d'un artisan pour un jour de semaine donné.
     * Servira au calcul des créneaux réservables pour une date :
     * on prend le jour ISO de la date, puis les plages de ce jour.
     */

     public function findByArtisanIdAndJour(int $idArtisan, int $jourSemaine): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_disponibilite, jour_semaine, heure_debut, heure_fin, id_artisan
             FROM disponibilites
             WHERE id_artisan = :id_artisan
               AND jour_semaine = :jour_semaine
             ORDER BY heure_debut ASC'
        );
        $stmt->execute([
            'id_artisan' => $idArtisan,
            'jour_semaine' => $jourSemaine,
        ]);

        return $stmt->fetchAll();
    }
}