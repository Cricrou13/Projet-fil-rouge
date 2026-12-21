<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class DevisModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->connect();
    }

     /**
     * Un devis par son identifiant, ou null s'il n'existe pas.
     */

      public function findById(int $idDevis): ?array
    {
         $sql = 'SELECT id_devis, date_demande, description_demande,
                       montant_propose, statut, id_artisan, id_client
                FROM devis
                WHERE id_devis = :id_devis';

                 // Valeur extérieure => requête préparée.
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_devis' => $idDevis]);

        $devis = $stmt->fetch();

        // fetch() rend false si aucune ligne : on convertit en null,
        // le modèle constate, le contrôleur décidera quoi répondre.
        return $devis === false ? null : $devis;
    }

    /**
     * Devis reçus par un artisan, du plus récent au plus ancien.
     *
     * 
     *  * @return array<int, array<string, mixed>>
     */

     public function findByArtisanId(int $idArtisan,): array
    {
     $sql = 'SELECT id_devis, date_demande, description_demande,
                       montant_propose, statut, id_artisan, id_client
                FROM devis
                WHERE id_artisan = :id_artisan
                ORDER BY date_demande DESC, id_devis DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_artisan' => $idArtisan]);

        return $stmt->fetchAll();
    }

     /**
     * Devis demandés par un client, du plus récent au plus ancien.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findByClientId(int $idClient): array
    {
        $sql = 'SELECT id_devis, date_demande, description_demande,
                       montant_propose, statut, id_artisan, id_client
                FROM devis
                WHERE id_client = :id_client
                ORDER BY date_demande DESC, id_devis DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_client' => $idClient]);

        return $stmt->fetchAll();
    }
}