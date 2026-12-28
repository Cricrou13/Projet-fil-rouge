<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\PrestationController;
use App\Controllers\ArtisanController;

use Dotenv\Dotenv;

require dirname(__DIR__) . '/vendor/autoload.php';

$envPath = dirname(__DIR__);
if (is_file($envPath . '/.env')) {
    $dotenv = Dotenv::createImmutable($envPath);
    $dotenv->safeLoad();
}

// En-têtes CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$route = $_GET['route'] ?? '';

if ($route === '') {
    echo json_encode([
        'message' => "Bienvenue sur l'API Infintime !",
        'status' => 'success',
    ]);
    exit;
}

$authController = new AuthController();
$prestationController = new PrestationController();
$artisanController = new ArtisanController();

match ($route) {
    'login' => $authController->login(),
    'register' => $authController->register(),
    'prestations' => $prestationController->listByArtisan(),
    'artisans' => $artisanController->list(),

    default => (function () {

        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Route introuvable.',
        ]);
    })(),
};