<?php
// ============================================
// categories.php - Toutes les catégories
// ============================================

session_start();
require_once 'includes/connexion.php';

$categories = $conn->query("SELECT c.*, COUNT(p.id) as nb_produits FROM categories c LEFT JOIN produits p ON p.categorie_id = c.id GROUP BY c.id");

$icones = ['./assets/iconmakeup.png','./assets/visage.png','./assets/iconparfum.png','./assets/iconhaircare.png','./assets/iconbodycare.png','./assets/iconacess (1).png'];
$emojis = ['💄','🧴','🌸','💇','🛁','✨'];

$page_title = "Catégories - Beauty Store";
$page_css   = "";
include 'includes/header.php';
?>

<style>
.cat-page { max-width:1200px; margin:30px auto; padding:0 20px; }
.cat-page h1 { font-family:'Playfair Display',serif; font-size:32px; font-weight:700; margin-bottom:8px; }
.cat-page .sous { color:var(--gris); margin-bottom:32px; font-size:14px; }
.cat-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
.cat-big-card {
    display:flex; align-items:center; gap:20px;
    padding:28px 24px;
    border:1px solid var(--border); border-radius:16px;
    text-decoration:none; color:var(--noir);
    transition:all 0.2s;
    background:white;
}
.cat-big-card:hover { border-color:var(--rouge); box-shadow:0 6px 24px rgba(200,16,46,0.1); transform:translateY(-2px); }
.cat-big-card .emoji { font-size:48px; flex-shrink:0; }
.cat-big-card h3 { font-size:18px; font-weight:700; margin-bottom:4px; }
.cat-big-card p { font-size:13px; color:var(--gris); }
.cat-big-card span { font-size:12px; color:var(--rouge); font-weight:700; margin-top:4px; display:block; }
@media(max-width:768px){ .cat-grid{ grid-template-columns:1fr 1fr; } }
@media(max-width:480px){ .cat-grid{ grid-template-columns:1fr; } }
</style>

<div class="breadcrumb">
    <a href="index.php">Accueil</a> <span>›</span> <strong>Catégories</strong>
</div>

<div class="cat-page">
    <h1>Toutes les catégories</h1>
    <p class="sous">Explorez notre sélection de produits par catégorie</p>

    <div class="cat-grid">
        <?php $i = 0; while ($cat = $categories->fetch_assoc()): ?>
        <a href="produits.php?cat=<?= $cat['id'] ?>" class="cat-big-card">
            <div class="emoji"><?= $emojis[$i] ?? '✨' ?></div>
            <div>
                <h3><?= htmlspecialchars($cat['nom']) ?></h3>
                <p><?= htmlspecialchars($cat['description'] ?? 'Découvrez nos produits') ?></p>
                <span><?= $cat['nb_produits'] ?> produit<?= $cat['nb_produits'] > 1 ? 's' : '' ?></span>
            </div>
        </a>
        <?php $i++; endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>