<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class PrestationModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->connect();
    }

    /**
     * Récupère une prestation par son identifiant,
     * qu'elle soit active ou non : c'est l'accès "interne",
     * par exemple pour afficher un rendez-vous passé.
     */

     public function findById(int $idPrestation): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_prestation, libelle, description, tarif,
                    duree_estimee, actif, id_artisan
             FROM prestations
             WHERE id_prestation = :id_prestation
             LIMIT 1'
        );
        $stmt->execute(['id_prestation' => $idPrestation]);
        $prestation = $stmt->fetch();

        return $prestation !== false ? $prestation : null;
    }

    /**
     * Liste les prestations actives d'un artisan,
     * triées par libellé pour un affichage stable côté client.
     * Une prestation désactivée (actif = 0) reste en base
     * pour l'historique, mais n'est plus réservable.
     */

    public function findActivesByArtisanId(int $idArtisan): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_prestation, libelle, description, tarif,
                    duree_estimee, actif, id_artisan
             FROM prestations
             WHERE id_artisan = :id_artisan
               AND actif = 1
             ORDER BY libelle ASC'
        );
        $stmt->execute(['id_artisan' => $idArtisan]);

        return $stmt->fetchAll();
    }
}