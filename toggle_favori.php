<?php
// ============================================
// toggle_favori.php - Ajouter/retirer des favoris
// ============================================

session_start();
require_once 'includes/connexion.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = $_SESSION['utilisateur_id'];
    $pid = (int)($_POST['produit_id'] ?? 0);
    $redirect = $_POST['redirect'] ?? $_SERVER['HTTP_REFERER'] ?? 'index.php';

    if ($pid > 0) {
        // Vérifier si déjà en favori
        $check = $conn->prepare("SELECT id FROM favoris WHERE utilisateur_id=? AND produit_id=?");
        $check->bind_param("ii", $uid, $pid);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            // Retirer des favoris
            $conn->query("DELETE FROM favoris WHERE utilisateur_id=$uid AND produit_id=$pid");
        } else {
            // Ajouter aux favoris
            $stmt = $conn->prepare("INSERT INTO favoris (utilisateur_id, produit_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $uid, $pid);
            $stmt->execute();
            $stmt->close();
        }
        $check->close();
    }

    header("Location: " . $redirect);
    exit;
}

header("Location: index.php");
exit;