<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class ConcernerModel
{
    private PDO $pdo;

    public function __construct()
    {
         $this->pdo = (new Database())->connect();
    }

     /**
     * Prestations d'un rendez-vous, avec le prix appliqué à la réservation.
     *
     * @return array<int, array<string, mixed>>
     */

      public function findByRdvId(int $idRdv): array
    {
        // Jointure pour récupérer le libellé lisible de la prestation,
        // mais le prix vient de concerner.prix_applique, pas du tarif
        // actuel : c'est le prix figé au moment de la réservation.
        $sql = 'SELECT c.id_prestation, c.id_rdv, c.prix_applique,
                       p.libelle, p.duree_estimee
                FROM concerner c
                JOIN prestations p ON p.id_prestation = c.id_prestation
                WHERE c.id_rdv = :id_rdv
                ORDER BY p.libelle';

        // Valeur extérieure => requête préparée, comme d'habitude.
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_rdv' => $idRdv]);

        return $stmt->fetchAll();
    }
}