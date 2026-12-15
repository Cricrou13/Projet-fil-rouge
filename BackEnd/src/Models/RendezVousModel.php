<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class RendezVousModel
{
    private PDO $pdo;

    public function __construct()
    {
        // Connexion partagée, comme les autres modèles
       $this->pdo = (new Database())->connect();
    }

    public function findById(int $idRdv): ?array
    {
        // Valeur extérieure : requête préparée obligatoire
        $sql = 'SELECT id_rdv, date_heure_debut, date_heure_fin,
                       statut, remarque, id_artisan, id_client
                FROM rendez_vous
                WHERE id_rdv = :id_rdv';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_rdv' => $idRdv]);
        $rdv = $stmt->fetch();
        return $rdv === false ? null : $rdv;
    }

    public function findByArtisanId(int $idArtisan): array
    {
        // Tri chronologique : l'agenda se lit du plus tôt au plus tard
        $sql = 'SELECT id_rdv, date_heure_debut, date_heure_fin,
                       statut, remarque, id_artisan, id_client
                FROM rendez_vous
                WHERE id_artisan = :id_artisan
                ORDER BY date_heure_debut ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_artisan' => $idArtisan]);
        return $stmt->fetchAll();
    }

    public function findByClientId(int $idClient): array
    {
        $sql = 'SELECT id_rdv, date_heure_debut, date_heure_fin,
                       statut, remarque, id_artisan, id_client
                FROM rendez_vous
                WHERE id_client = :id_client
                ORDER BY date_heure_debut ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_client' => $idClient]);
        return $stmt->fetchAll();
    }

    /**
 * Indique si un créneau chevauche un rendez-vous existant
 * du même artisan. Les rendez-vous annulés sont ignorés :
 * un créneau libéré redevient réservable.
 */
public function existsOverlap(int $idArtisan, string $debut, string $fin): bool
{
    $sql = 'SELECT COUNT(*) FROM rendez_vous
            WHERE id_artisan = :id_artisan
              AND statut <> :statut_annule
              AND date_heure_debut < :fin
              AND date_heure_fin > :debut';
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        'id_artisan'    => $idArtisan,
        'statut_annule' => 'annule',
        'debut'         => $debut,
        'fin'           => $fin,
    ]);
    return (int) $stmt->fetchColumn() > 0;
}
}