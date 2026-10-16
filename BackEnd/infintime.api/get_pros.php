<?php
require_once "db.php";

try {
    // Requête JOIN pour récupérer les informations combinées des tables Artisans et Utilisateurs
    $sql = "SELECT 
                a.id_artisan, 
                a.nom_etablissement, 
                a.siret, 
                a.description, 
                a.adresse_etablissement, 
                a.code_postal, 
                a.ville, 
                u.nom, 
                u.prenom, 
                u.email, 
                u.telephone 
            FROM Artisans a
            INNER JOIN Utilisateurs u ON a.Id_utilisateur = u.Id_utilisateur";

    $stmt = $pdo->query($sql);
    $pros = $stmt->fetchAll();

    echo json_encode($pros);
} catch (PDOException $e) {
    echo json_encode(["error" => "Erreur : " . $e->getMessage()]);
}