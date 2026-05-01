<?php
// ============================================
// favoris.php - Mes produits favoris
// ============================================

session_start();
require_once 'includes/connexion.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php?redirect=favoris.php");
    exit;
}

$uid = $_SESSION['utilisateur_id'];

$favoris = $conn->query("
    SELECT p.*
    FROM favoris f
    JOIN produits p ON f.produit_id = p.id
    WHERE f.utilisateur_id = $uid
    ORDER BY f.date_ajout DESC
");

$emoji_map = [
    'rouge_levres.jpg'=>'💄','serum.jpg'=>'🧴','palette.jpg'=>'🎨',
    'parfum.jpg'=>'🌸','fond_teint.jpg'=>'🏺','mascara.jpg'=>'👁️',
    'eyeliner.jpg'=>'🖊️','blush.jpg'=>'🌷','creme.jpg'=>'🫙','huile.jpg'=>'💧'
];

$page_title = "Mes favoris - Beauty Store";
$page_css   = "";
include 'includes/header.php';
?>

<style>
.fav-page { max-width:1200px; margin:30px auto; padding:0 20px; }
.fav-page h1 { font-family:'Playfair Display',serif; font-size:28px; font-weight:700; margin-bottom:24px; }
.vide { text-align:center; padding:60px 20px; color:var(--gris); }
.vide .ico { font-size:60px; margin-bottom:16px; }
.vide h3 { font-family:'Playfair Display',serif; font-size:22px; margin-bottom:10px; color:var(--noir); }
</style>

<div class="breadcrumb">
    <a href="index.php">Accueil</a> <span>›</span>
    <a href="compte.php">Mon compte</a> <span>›</span>
    <strong>Mes favoris</strong>
</div>

<div class="fav-page">
    <h1>🤍 Mes favoris (<?= $favoris->num_rows ?>)</h1>

    <?php if ($favoris->num_rows === 0): ?>
    <div class="vide">
        <div class="ico">🤍</div>
        <h3>Aucun favori pour l'instant</h3>
        <p>Ajoutez des produits à vos favoris en cliquant sur le cœur 🤍.</p>
        <a href="produits.php" class="btn-rouge" style="margin-top:16px;display:inline-block;">Découvrir les produits</a>
    </div>
    <?php else: ?>
    <div class="products-grid">
        <?php while ($prod = $favoris->fetch_assoc()): ?>
        <div class="product-card">
            <a href="produit.php?id=<?= $prod['id'] ?>">
                <div class="img-wrap">
                    <div style="font-size:70px;display:flex;align-items:center;justify-content:center;height:100%;background:linear-gradient(135deg,#fff5f7,#ffe0e8);">
                        <?= $emoji_map[$prod['image']] ?? '💋' ?>
                    </div>
                </div>
            </a>
            <!-- Retirer des favoris -->
            <form method="POST" action="toggle_favori.php" style="position:absolute;top:10px;right:10px;">
                <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                <input type="hidden" name="redirect" value="favoris.php">
                <button type="submit" class="fav-btn" title="Retirer des favoris">❤️</button>
            </form>

            <div class="card-body">
                <a href="produit.php?id=<?= $prod['id'] ?>">
                    <div class="card-name"><?= htmlspecialchars($prod['nom']) ?></div>
                </a>
                <div style="font-size:11px;color:var(--gris);"><?= htmlspecialchars($prod['marque']) ?></div>
                <div class="stars">
                    <?= str_repeat('★', round($prod['note_moyenne'])) ?><?= str_repeat('☆', 5-round($prod['note_moyenne'])) ?>
                    <span class="avis">(<?= $prod['nb_avis'] ?>)</span>
                </div>
            </div>

            <div class="card-footer">
                <span class="prix">€<?= number_format($prod['prix'], 2, ',', '') ?></span>
                <form method="POST" action="ajouter_panier.php">
                    <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                    <input type="hidden" name="redirect" value="favoris.php">
                    <button type="submit" class="add-cart" title="Ajouter au panier"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>