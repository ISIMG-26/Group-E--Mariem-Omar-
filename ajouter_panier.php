<?php
// ============================================
// ajouter_panier.php - Action ajout au panier
// ============================================

session_start();
require_once 'includes/connexion.php';

// Si non connecté → rediriger vers login
if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php?redirect=panier.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $uid        = $_SESSION['utilisateur_id'];
    $produit_id = (int)($_POST['produit_id'] ?? 0);
    $quantite   = max(1, (int)($_POST['quantite'] ?? 1));
    $redirect   = $_POST['redirect'] ?? 'index.php';

    if ($produit_id > 0) {
        // Vérifier si déjà dans le panier
        $check = $conn->prepare("SELECT id, quantite FROM panier WHERE utilisateur_id=? AND produit_id=?");
        $check->bind_param("ii", $uid, $produit_id);
        $check->execute();
        $existing = $check->get_result()->fetch_assoc();
        $check->close();

        if ($existing) {
            // Mettre à jour la quantité
            $nouvelle_qte = $existing['quantite'] + $quantite;
            $stmt = $conn->prepare("UPDATE panier SET quantite=? WHERE utilisateur_id=? AND produit_id=?");
            $stmt->bind_param("iii", $nouvelle_qte, $uid, $produit_id);
            $stmt->execute();
            $stmt->close();
        } else {
            // Insérer dans le panier
            $stmt = $conn->prepare("INSERT INTO panier (utilisateur_id, produit_id, quantite) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $uid, $produit_id, $quantite);
            $stmt->execute();
            $stmt->close();
        }

        $_SESSION['panier_message'] = "✅ Produit ajouté au panier !";
    }

    // Rediriger vers la page précédente
    header("Location: " . urldecode($redirect));
    exit;
}

header("Location: index.php");
exit;