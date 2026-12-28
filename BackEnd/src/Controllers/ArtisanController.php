<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ArtisanModel;
use Throwable;

class ArtisanController
{
    private ArtisanModel $artisanModel;

    public function __construct()
    {
        $this->artisanModel = new ArtisanModel();
    }

    /**
     * Liste tous les artisans, pour la page de choix du client.
     * Aucun paramètre : la demande est toujours valide,
     * donc pas de validation d'entrée ici.
     */
    public function list(): void
    {
        try {
            // Le contrôleur délègue la lecture au modèle,
            // comme pour les prestations : aucun SQL ici.
            $artisans = $this->artisanModel->findAll();

            // S'il n'y a aucun artisan, findAll() retourne
            // une liste vide : c'est une réponse valide.
            $this->jsonResponse([
                'success' => true,
                'artisans' => $artisans,
            ]);
        } catch (Throwable $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Erreur serveur lors de la récupération des artisans.',
            ], 500);
        }
    }

    private function jsonResponse(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
    }
}