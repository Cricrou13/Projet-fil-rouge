<?php
// Désactive l'affichage HTML des avertissements pour ne pas polluer le JSON
error_reporting(0);
ini_set('display_errors', 0);

// En-têtes CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Traitement des requêtes OPTIONS (Preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once "db.php";

// Récupération des données JSON envoyées par le client
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(200);
    echo json_encode(["success" => false, "message" => "Données JSON invalides ou vides."]);
    exit();
}

$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    http_response_code(200);
    echo json_encode(["success" => false, "message" => "Veuillez remplir l'email et le mot de passe."]);
    exit();
}

try {
    // Récupération de l'utilisateur par son email (le métier vient de la fiche artisan)
    $stmt = $pdo->prepare("SELECT u.Id_utilisateur, u.nom, u.prenom, u.email, u.mot_de_passe, u.role, a.metier
                           FROM Utilisateurs u
                           LEFT JOIN Artisans a ON a.Id_utilisateur = u.Id_utilisateur
                           WHERE u.email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérification du mot de passe haché. La comparaison en clair qui suivait ce
    // test acceptait n'importe quelle ligne dont mot_de_passe était stocké en
    // texte : la colonne sensée être hachée ne protégeait donc rien du tout.
    if ($user && password_verify($password, $user['mot_de_passe'])) {
        
        // Supprimer le mot de passe haché du tableau envoyé en réponse
        unset($user['mot_de_passe']);

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Connexion réussie.",
            "user" => $user
        ]);
    } else {
        http_response_code(200);
        echo json_encode(["success" => false, "message" => "Identifiants incorrects."]);
    }

} catch (PDOException $e) {
    http_response_code(200);
    echo json_encode(["success" => false, "message" => "Erreur de base de données."]);
}