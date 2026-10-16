<?php
// En-têtes pour autoriser les requêtes (CORS)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

echo json_encode([
    "message" => "Bienvenue sur l'API Infintime !",
    "status" => "success"
]);
?>