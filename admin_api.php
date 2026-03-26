<?php
// admin_api.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

session_start();

// Vérifier si l'admin est connecté
function checkAuth() {
    if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Non authentifié']);
        exit;
    }
}

// Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'login') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $sql = "SELECT * FROM admins WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':username' => $data['username']]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($data['password'], $admin['password'])) {
        $_SESSION['admin_logged'] = true;
        echo json_encode(['success' => true, 'message' => 'Connexion réussie']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Identifiants incorrects']);
    }
    exit;
}

// Logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

// Récupérer les inscriptions
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_inscriptions') {
    checkAuth();
    
    $sql = "SELECT * FROM inscriptions ORDER BY date_inscription DESC";
    $stmt = $pdo->query($sql);
    $inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'data' => $inscriptions]);
    exit;
}

// Récupérer les statistiques
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_stats') {
    checkAuth();
    
    $stats = [];
    
    // Total inscriptions
    $stmt = $pdo->query("SELECT COUNT(*) FROM inscriptions");
    $stats['total'] = $stmt->fetchColumn();
    
    // Par discipline
    $stmt = $pdo->query("SELECT discipline, COUNT(*) FROM inscriptions GROUP BY discipline");
    $stats['disciplines'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Par formule
    $stmt = $pdo->query("SELECT formule, COUNT(*) FROM inscriptions GROUP BY formule");
    $stats['formules'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    echo json_encode(['success' => true, 'data' => $stats]);
    exit;
}
?>