<?php
// ============================================
// includes/connexion.php
// Connexion à la base de données MySQL
// ============================================

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Utilisateur XAMPP par défaut
define('DB_PASS', '');           // Mot de passe XAMPP par défaut (vide)
define('DB_NAME', 'beauty_store');

// Tentative de connexion
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Vérification de la connexion
if ($conn->connect_error) {
    die("❌ Erreur de connexion à la base de données : " . $conn->connect_error);
}

// Encodage UTF-8 pour les accents
$conn->set_charset("utf8mb4");
?>