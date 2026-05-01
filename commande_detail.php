<?php
// ============================================
// commandes.php - Historique des commandes
// ============================================

session_start();
require_once 'includes/connexion.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php?redirect=commandes.php");
    exit;
}

$uid = $_SESSION['utilisateur_id'];

// Message de succès commande
$succes = '';
if (isset($_SESSION['commande_succes'])) {
    $succes = $_SESSION['commande_succes'];
    unset($_SESSION['commande_succes']);
}

// Récupérer les commandes
$commandes = $conn->query("
    SELECT c.*, COUNT(cd.id) as nb_articles
    FROM commandes c
    LEFT JOIN commande_details cd ON cd.commande_id = c.id
    WHERE c.utilisateur_id = $uid
    GROUP BY c.id
    ORDER BY c.date_commande DESC
");

$page_title = "Mes commandes - Beauty Store";
$page_css   = "";
include 'includes/header.php';
?>

<style>
.cmd-page { max-width:900px; margin:30px auto; padding:0 20px; }
.cmd-page h1 { font-family:'Playfair Display',serif; font-size:28px; font-weight:700; margin-bottom:24px; }
.cmd-card {
    border:1px solid var(--border); border-radius:12px;
    padding:20px 24px; margin-bottom:16px; background:white;
    display:flex; align-items:center; justify-content:space-between; gap:20px;
}
.cmd-card:hover { box-shadow:var(--shadow); }
.cmd-id { font-weight:700; font-size:15px; }
.cmd-date { font-size:13px; color:var(--gris); margin-top:2px; }
.cmd-articles { font-size:13px; color:var(--gris-fonce); }
.cmd-total { font-family:'Playfair Display',serif; font-size:20px; font-weight:700; color:var(--rouge); }
.cmd-statut {
    display:inline-block; padding:5px 14px;
    border-radius:20px; font-size:12px; font-weight:700;
    background:#d4edda; color:#155724;
}
.cmd-statut.en_cours { background:#fff3cd; color:#856404; }
.cmd-statut.annulee { background:#f8d7da; color:#721c24; }
.btn-voir {
    padding:8px 18px; border:1px solid var(--border);
    border-radius:8px; font-size:13px; font-weight:600;
    color:var(--gris-fonce); transition:all 0.2s;
    white-space:nowrap;
}
.btn-voir:hover { border-color:var(--rouge); color:var(--rouge); }
.vide { text-align:center; padding:60px 20px; color:var(--gris); }
.vide .ico { font-size:60px; margin-bottom:16px; }
.vide h3 { font-family:'Playfair Display',serif; font-size:22px; margin-bottom:10px; color:var(--noir); }
@media(max-width:600px){
    .cmd-card { flex-direction:column; align-items:flex-start; gap:10px; }
}
</style>

<div class="breadcrumb">
    <a href="index.php">Accueil</a> <span>›</span>
    <a href="compte.php">Mon compte</a> <span>›</span>
    <strong>Mes commandes</strong>
</div>

<div class="cmd-page">
    <h1>📦 Mes commandes</h1>

    <?php if ($succes): ?>
        <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>

    <?php if ($commandes->num_rows === 0): ?>
    <div class="vide">
        <div class="ico">📦</div>
        <h3>Aucune commande pour l'instant</h3>
        <p>Découvrez nos produits et passez votre première commande.</p>
        <a href="produits.php" class="btn-rouge" style="margin-top:16px;display:inline-block;">Voir les produits</a>
    </div>
    <?php else: ?>
    <?php while ($cmd = $commandes->fetch_assoc()): ?>
    <div class="cmd-card">
        <div>
            <div class="cmd-id">Commande #<?= $cmd['id'] ?></div>
            <div class="cmd-date"><?= date('d/m/Y à H:i', strtotime($cmd['date_commande'])) ?></div>
            <div class="cmd-articles" style="margin-top:4px;"><?= $cmd['nb_articles'] ?> article<?= $cmd['nb_articles'] > 1 ? 's' : '' ?></div>
        </div>
        <div>
            <span class="cmd-statut <?= $cmd['statut'] ?? 'livree' ?>">
                <?= ucfirst(str_replace('_', ' ', $cmd['statut'] ?? 'Livrée')) ?>
            </span>
        </div>
        <div class="cmd-total">€<?= number_format($cmd['total'], 2, ',', '') ?></div>
        <a href="commande_detail.php?id=<?= $cmd['id'] ?>" class="btn-voir">Voir le détail →</a>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>