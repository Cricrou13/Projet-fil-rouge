<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class ClientModel
{
     private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->connect();
    }
    
    /**
     * Récupère la fiche client par son identifiant.
     * null si aucun client ne correspond.
     */

    public function findById(int $idClient): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_client, adresse_facturation, code_postal, ville, Id_utilisateur
             FROM client
             WHERE id_client = :id_client
             LIMIT 1'
        );
        $stmt->execute(['id_client' => $idClient]);
        $client = $stmt->fetch();

        return $client !== false ? $client : null;
    }

    /**
     * Récupère la fiche client rattachée à un compte utilisateur.
     * C'est la traduction en code de l'héritage XT de ton MCD :
     * un utilisateur client possède exactement une fiche client,
     * et la colonne Id_utilisateur est UNIQUE en base,
     * donc au plus un résultat — d'où le LIMIT 1.
     */

     public function findByUtilisateurId(int $idUtilisateur): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_client, adresse_facturation, code_postal, ville, Id_utilisateur
             FROM client
             WHERE Id_utilisateur = :id_utilisateur
             LIMIT 1'
        );
        $stmt->execute(['id_utilisateur' => $idUtilisateur]);
        $client = $stmt->fetch();

        return $client !== false ? $client : null;
    }

}
