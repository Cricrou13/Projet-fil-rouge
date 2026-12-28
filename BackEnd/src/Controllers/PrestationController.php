<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\PrestationModel;
use Throwable;

class PrestationController
{
    private PrestationModel $prestationModel;

    public function __construct()
    {
        $this->prestationModel = new PrestationModel();
        $artisanController = new ArtisanController();

    }

    /**
     * Liste les prestations actives d'un artisan.
     * L'identifiant de l'artisan arrive en paramètre d'URL :
     * ?route=prestations&id_artisan=1
     */
    public function listByArtisan(): void
    {
        // Validation de l'entrée : un identifiant est un entier positif.
        // Sans lui, on répond 400 (demande incorrecte) sans toucher la base.
        $idArtisan = filter_input(INPUT_GET, 'id_artisan', FILTER_VALIDATE_INT);

        if ($idArtisan === false || $idArtisan === null || $idArtisan <= 0) {
            $this->jsonResponse([
                'success' => false,
                'message' => "Paramètre id_artisan manquant ou invalide.",
            ], 400);
            return;
        }

        try {
            // Le contrôleur délègue la lecture au modèle :
            // aucune requête SQL ici, c'est la séparation MVC.
            $prestations = $this->prestationModel->findActivesByArtisanId($idArtisan);

            // Un artisan sans prestation active donne une liste vide,
            // pas une erreur : c'est une réponse valide.
            $this->jsonResponse([
                'success' => true,
                'prestations' => $prestations,
            ]);
        } catch (Throwable $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Erreur serveur lors de la récupération des prestations.',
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