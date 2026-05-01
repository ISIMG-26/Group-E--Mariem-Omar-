<?php
// ============================================
// includes/header.php
// En-tête commun à toutes les pages
// ============================================

// Démarrage de la session (si pas déjà démarrée)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connexion à la base de données
require_once __DIR__ . '/connexion.php';

// Compter les articles dans le panier (si connecté)
$nb_panier = 0;
if (isset($_SESSION['utilisateur_id'])) {
    $uid = $_SESSION['utilisateur_id'];
    $res = $conn->query("SELECT SUM(quantite) as total FROM panier WHERE utilisateur_id = $uid");
    $row = $res->fetch_assoc();
    $nb_panier = $row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Beauty Store' ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/<?= $page_css ?? 'index' ?>.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">


  <!-- Web Awesome -->
<link rel="stylesheet" href="https://ka-f.webawesome.com/webawesome@3.6.0/styles/themes/default.css">
<script type="module" src="https://ka-f.webawesome.com/webawesome@3.6.0/webawesome.loader.js"></script>

<!-- Optional CSS reset ("Native Styles") -->
<link rel="stylesheet" href="https://ka-f.webawesome.com/webawesome@3.6.0/styles/native.css">

<link rel="stylesheet" href="https://ka-f.webawesome.com/webawesome@3.6.0/styles/webawesome.css">
<script type="module" src="https://ka-f.webawesome.com/webawesome@3.6.0/webawesome.loader.js"></script>

<!-- Option 1: use all Web Awesome styles -->
<link rel="stylesheet" href="/dist/styles/webawesome.css" />


<!-- Option 2: pick and choose styles -->

<!-- theme (required) -->
<link rel="stylesheet" href="/dist/styles/themes/default.css" />

<!-- native styles (optional) -->
<link rel="stylesheet" href="/dist/styles/native.css" />

<!-- CSS utilities (optional) -->
<link rel="stylesheet" href="/dist/styles/utilities.css" />


</head>
<body>



<!-- EN-TÊTE PRINCIPAL -->
<header class="header">
    <div class="header-inner">
        <!-- Logo -->
        <a href="index.php" class="logo">
            <span class="logo-main">BEAUTY STORE</span>
            <span class="logo-sub">POUR FEMMES</span>
        </a>

        <!-- Barre de recherche -->
        <form class="search-bar" action="recherche.php" method="GET">
            <input type="text" name="q" placeholder="Rechercher des produits..."
                   value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            <button type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg></button>
        </form>

        <!-- Icônes actions -->
        <div class="header-actions">
            <!-- Favoris -->
            <a href="favoris.php" class="action-icon" title="Mes favoris">
                <span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-icon lucide-heart"><path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"/></svg></span>
            </a>

            <!-- Panier -->
            <a href="panier.php" class="action-icon cart-icon" title="Mon panier">
                <span> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg> </span>
                <?php if ($nb_panier > 0): ?>
                    <span class="badge"><?= $nb_panier ?></span>
                <?php endif; ?>
            </a>

            <!-- Connexion / Compte -->
            <?php if (isset($_SESSION['utilisateur_id'])): ?>
                <a href="compte.php" class="btn-compte"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-user-round-icon lucide-circle-user-round"><path d="M17.925 20.056a6 6 0 0 0-11.851.001"/><circle cx="12" cy="11" r="4"/><circle cx="12" cy="12" r="10"/></svg></a>
                <a href="deconnexion.php" class="btn-deconnexion">Déconnexion</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Se connecter</a>
                <a href="signin.php" class="btn-signup">S'inscrire</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Navigation principale -->
    <nav class="navbar">
        <a href="index.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">Accueil</a>
        <a href="produits.php?filtre=nouveau">Nouveautés</a>
        <a href="produits.php?filtre=meilleure_vente">Meilleures ventes</a>
        <a href="produits.php?filtre=promo">Promotions</a>
    </nav>
</header> 