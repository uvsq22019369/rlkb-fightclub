<?php
// install.php - Exécute ce fichier une seule fois pour créer la base de données

$host = 'localhost';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Créer la base de données
    $sql = "CREATE DATABASE IF NOT EXISTS rlkb_fightclub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);
    echo "✅ Base de données créée<br>";
    
    // Utiliser la base
    $pdo->exec("USE rlkb_fightclub");
    
    // Créer la table inscriptions
    $sql = "CREATE TABLE IF NOT EXISTS inscriptions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        telephone VARCHAR(20) NOT NULL,
        date_naissance DATE NOT NULL,
        discipline VARCHAR(50) NOT NULL,
        formule VARCHAR(50) NOT NULL,
        niveau VARCHAR(50),
        newsletter TINYINT DEFAULT 0,
        date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
        status TINYINT DEFAULT 1
    )";
    $pdo->exec($sql);
    echo "✅ Table inscriptions créée<br>";
    
    // Créer la table admins
    $sql = "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "✅ Table admins créée<br>";
    
    // Créer un compte admin par défaut (mot de passe: admin123)
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO admins (username, password) VALUES ('admin', '$password_hash')
            ON DUPLICATE KEY UPDATE username = username";
    $pdo->exec($sql);
    echo "✅ Compte admin créé (identifiant: admin, mot de passe: admin123)<br>";
    
    echo "<br><strong>Installation terminée !</strong>";
    
} catch(PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>