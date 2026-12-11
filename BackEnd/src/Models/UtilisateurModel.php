<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class UtilisateurModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->connect();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT Id_utilisateur, nom, prenom, email, mot_de_passe, telephone, date_creation, role
             FROM utilisateurs
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user !== false ? $user : null;
    }

    public function create(array $data): bool
    {
        $telephone = isset($data['telephone']) && $data['telephone'] !== ''
            ? (string) $data['telephone']
            : null;

        $stmt = $this->pdo->prepare(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, date_creation, role)
             VALUES (:nom, :prenom, :email, :mot_de_passe, :telephone, NOW(), :role)'
        );

        return $stmt->execute([
            'nom' => (string) $data['nom'],
            'prenom' => (string) $data['prenom'],
            'email' => (string) $data['email'],
            'mot_de_passe' => (string) $data['mot_de_passe'],
            'telephone' => $telephone,
            'role' => (string) $data['role'],
        ]);
    }
}