<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UtilisateurModel;
use Throwable;

class AuthController
{
    private UtilisateurModel $utilisateurModel;

    public function __construct()
    {
        $this->utilisateurModel = new UtilisateurModel();
    }

    public function login(): void
    {
        $input = $this->getJsonInput();
        $email = trim((string) ($input['email'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Email et mot de passe requis.',
            ], 400);
            return;
        }

        try {
            $user = $this->utilisateurModel->findByEmail($email);

            if (!$user || !password_verify($password, (string) $user['mot_de_passe'])) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Identifiants incorrects.',
                ], 401);
                return;
            }

            unset($user['mot_de_passe']);

            $this->jsonResponse([
                'success' => true,
                'user' => $user,
            ]);
        } catch (Throwable $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Erreur serveur lors de la connexion.',
            ], 500);
        }
    }

    public function register(): void
    {
        $input = $this->getJsonInput();
        $nom = trim((string) ($input['nom'] ?? ''));
        $prenom = trim((string) ($input['prenom'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        $role = ($input['role'] ?? 'client') === 'artisan' ? 'artisan' : 'client';

        if ($nom === '' || $prenom === '' || $email === '' || $password === '') {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Tous les champs obligatoires doivent être remplis.',
            ], 400);
            return;
        }

        try {
            if ($this->utilisateurModel->findByEmail($email) !== null) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Cet email est déjà utilisé.',
                ], 409);
                return;
            }

            $created = $this->utilisateurModel->create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
                'telephone' => trim((string) ($input['telephone'] ?? '')),
                'role' => $role,
            ]);

            if (!$created) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => "Erreur lors de l'inscription.",
                ], 500);
                return;
            }

            $this->jsonResponse([
                'success' => true,
                'message' => 'Inscription réussie.',
            ], 201);
        } catch (Throwable $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => "Erreur serveur lors de l'inscription.",
            ], 500);
        }
    }

    private function getJsonInput(): array
    {
        $raw = file_get_contents('php://input');
        $decoded = json_decode($raw ?: '', true);
        return is_array($decoded) ? $decoded : [];
    }

    private function jsonResponse(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
    }
}