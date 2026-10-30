<?php
// 1. Gestion des en-têtes CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Réponse immédiate pour les requêtes preflight React
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Données JSON invalides ou vides."]);
    exit();
}

$nom = trim($data['nom'] ?? '');
$prenom = trim($data['prenom'] ?? '');
$email = trim($data['email'] ?? '');
$raw_password = $data['password'] ?? '';
$telephone = !empty($data['telephone']) ? trim($data['telephone']) : null;
$role = trim($data['role'] ?? 'client');

if (empty($nom) || empty($prenom) || empty($email) || empty($raw_password)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Champs obligatoires manquants."]);
    exit();
}

// Clés de métier partagées avec FrontEnd/src/data/metiers.js
$METIERS_AUTORISES = [
    'coiffure', 'electricite', 'terrassement', 'plomberie', 'peinture',
    'espaces-verts', 'nettoyage', 'menuiserie', 'informatique', 'maconnerie',
];

$isArtisan = ($role === 'pro' || $role === 'artisan');
$metier = trim($data['metier'] ?? '');

// Validé avant l'ouverture de la transaction pour ne jamais l'abandonner ouverte
if ($isArtisan && !in_array($metier, $METIERS_AUTORISES, true)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Veuillez sélectionner un métier valide."]);
    exit();
}

$password = password_hash($raw_password, PASSWORD_BCRYPT);
$date_creation = date('Y-m-d H:i:s'); // Ajout indispensable pour la BDD

try {
    // Vérification email
    $check = $pdo->prepare("SELECT Id_utilisateur FROM Utilisateurs WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
        http_response_code(409);
        echo json_encode(["success" => false, "message" => "Cet email est déjà utilisé."]);
        exit();
    }

    $pdo->beginTransaction();

    // Insertion Utilisateurs (avec date_creation)
    $stmtUser = $pdo->prepare("INSERT INTO Utilisateurs (nom, prenom, email, mot_de_passe, telephone, date_creation, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmtUser->execute([$nom, $prenom, $email, $password, $telephone, $date_creation, $role]);
    
    $userId = $pdo->lastInsertId();

    // Insertion Artisans / Client
    if ($isArtisan) {
        $nom_etablissement = $data['nom_etablissement'] ?? ($prenom . " " . $nom);
        $siret = $data['siret'] ?? '00000000000000';
        $description = $data['description'] ?? '';
       $adresse_etablissement = $data['adresse_etablissement'] ?? $data['adresse_facturation'] ?? '';
        $code_postal = $data['code_postal'] ?? '';
        $ville = $data['ville'] ?? '';

        $stmtPro = $pdo->prepare("INSERT INTO Artisans (nom_etablissement, metier, siret, description, adresse_etablissement, code_postal, ville, Id_utilisateur) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmtPro->execute([$nom_etablissement, $metier, $siret, $description, $adresse_etablissement, $code_postal, $ville, $userId]);
    } else {
        $adresse_facturation = $data['adresse_facturation'] ?? '';
        $code_postal = $data['code_postal'] ?? '';
        $ville = $data['ville'] ?? '';

        $stmtClient = $pdo->prepare("INSERT INTO Client (adresse_facturation, code_postal, ville, Id_utilisateur) VALUES (?, ?, ?, ?)");
        $stmtClient->execute([$adresse_facturation, $code_postal, $ville, $userId]);
    }

    $pdo->commit();
    http_response_code(201);
    echo json_encode(["success" => true, "message" => "Compte créé avec succès !", "id_utilisateur" => $userId]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Erreur SQL : " . $e->getMessage()]);
}