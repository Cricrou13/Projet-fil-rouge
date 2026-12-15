<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class ArtisanModel
{
    private PDO $pdo;

    public function __construct()
    {
        // Même connexion partagée que UtilisateurModel :
        // Database garde une seule instance PDO (propriété statique).
        $this->pdo = (new Database())->connect();
    }

     /**
     * Récupère la fiche artisan par son identifiant.
     * Retourne null si aucun artisan ne correspond :
     * le contrôleur décidera quoi répondre (404, message...),
     * ce n'est pas le rôle du modèle.
     */
    public function findById(int $idArtisan): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_artisan, nom_etablissement, metier, siret, description,
                    adresse_etablissement, code_postal, ville,
                    Id_utilisateur, date_creation
             FROM artisans
             WHERE id_artisan = :id_artisan
             LIMIT 1'
        );
        $stmt->execute(['id_artisan' => $idArtisan]);
        $artisan = $stmt->fetch();

            return $artisan !== false ? $artisan : null;
    }

    /**
     * Liste tous les artisans, du plus récent au plus ancien.
     * fetchAll() retourne un tableau vide s'il n'y a aucun artisan :
     * pas besoin de gérer un cas null ici.
     */

     public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id_artisan, nom_etablissement, metier, siret, description,
                    adresse_etablissement, code_postal, ville,
                    Id_utilisateur, date_creation
             FROM artisans
             ORDER BY date_creation DESC'
        );

        return $stmt->fetchAll();
    }
}