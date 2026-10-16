<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=UTF-8");

require_once "db.php";

$id = $_GET['id'] ?? null;

if (!$id || $id === 'undefined') {
    echo json_encode([
        "success" => false, 
        "message" => "ID d'artisan invalide ou manquant."
    ]);
    exit();
}

try {
    // 1. Récupération de l'utilisateur avec la clé exacte Id_utilisateur
    $stmt = $pdo->prepare("
        SELECT * FROM Utilisateurs 
        WHERE Id_utilisateur = :id
    ");
    $stmt->execute(['id' => $id]);
    $artisan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$artisan) {
        echo json_encode([
            "success" => false, 
            "message" => "Aucun utilisateur trouvé avec l'ID " . $id
        ]);
        exit();
    }

    // Masquage du mot de passe
    unset($artisan['mot_de_passe'], $artisan['password']);

    // 2. Récupération des prestations associées
    $stmtPresta = $pdo->prepare("
        SELECT * FROM Prestations 
        WHERE Id_artisan = :id
    ");
    $stmtPresta->execute(['id' => $id]);
    $artisan['prestations'] = $stmtPresta->fetchAll(PDO::FETCH_ASSOC);

    // 3. Réponse JSON
    echo json_encode([
        "success" => true, 
        "artisan" => $artisan
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false, 
        "message" => "Erreur SQL : " . $e->getMessage()
    ]);
}