<?php
// api_inscription.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Vérifier les champs obligatoires
    $required = ['nom', 'email', 'telephone', 'date_naissance', 'discipline', 'formule'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => "Champ $field manquant"]);
            exit;
        }
    }
    
    // Vérifier l'email
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Email invalide']);
        exit;
    }
    
    try {
        $sql = "INSERT INTO inscriptions (nom, email, telephone, date_naissance, discipline, formule, niveau, newsletter) 
                VALUES (:nom, :email, :telephone, :date_naissance, :discipline, :formule, :niveau, :newsletter)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $data['nom'],
            ':email' => $data['email'],
            ':telephone' => $data['telephone'],
            ':date_naissance' => $data['date_naissance'],
            ':discipline' => $data['discipline'],
            ':formule' => $data['formule'],
            ':niveau' => $data['niveau'] ?? null,
            ':newsletter' => isset($data['newsletter']) ? 1 : 0
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Inscription enregistrée avec succès']);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur : ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?>