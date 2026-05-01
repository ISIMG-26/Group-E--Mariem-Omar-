/<?php
// ============================================
// panier.php - Page du panier
// ============================================

session_start();
require_once 'includes/connexion.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php?redirect=panier.php");
    exit;
}

$uid = $_SESSION['utilisateur_id'];

// ---- TRAITEMENT DES ACTIONS ----
$message = '';

// Supprimer un article du panier
if (isset($_GET['supprimer'])) {
    $pid = (int)$_GET['supprimer'];
    $conn->query("DELETE FROM panier WHERE utilisateur_id=$uid AND produit_id=$pid");
    $message = "Article supprimé du panier.";
}

// Mettre à jour la quantité
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['maj_quantite'])) {
    $pid = (int)$_POST['produit_id'];
    $qte = max(1, (int)$_POST['quantite']); // minimum 1
    $stmt = $conn->prepare("UPDATE panier SET quantite=? WHERE utilisateur_id=? AND produit_id=?");
    $stmt->bind_param("iii", $qte, $uid, $pid);
    $stmt->execute();
}

// Passer la commande
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commander'])) {
    // Calculer le total
    $res = $conn->query("
        SELECT SUM(p.prix * pa.quantite) as total
        FROM panier pa
        JOIN produits p ON pa.produit_id = p.id
        WHERE pa.utilisateur_id = $uid
    ");
    $tot = $res->fetch_assoc()['total'] ?? 0;

    if ($tot > 0) {
        // Créer la commande
        $stmt = $conn->prepare("INSERT INTO commandes (utilisateur_id, total) VALUES (?, ?)");
        $stmt->bind_param("id", $uid, $tot);
        $stmt->execute();
        $commande_id = $conn->insert_id;

        // Enregistrer les détails
        $articles = $conn->query("
            SELECT pa.produit_id, pa.quantite, p.prix
            FROM panier pa JOIN produits p ON pa.produit_id=p.id
            WHERE pa.utilisateur_id=$uid
        ");
        while ($art = $articles->fetch_assoc()) {
            $s = $conn->prepare("INSERT INTO commande_details (commande_id,produit_id,quantite,prix_unitaire) VALUES (?,?,?,?)");
            $s->bind_param("iiid", $commande_id, $art['produit_id'], $art['quantite'], $art['prix']);
            $s->execute();
        }

        // Vider le panier
        $conn->query("DELETE FROM panier WHERE utilisateur_id=$uid");

        $_SESSION['commande_succes'] = "✅ Commande #$commande_id passée avec succès !";
        header("Location: commandes.php");
        exit;
    }
}

// ---- RÉCUPÉRER LE PANIER ----
$panier = $conn->query("
    SELECT pa.quantite, p.*
    FROM panier pa
    JOIN produits p ON pa.produit_id = p.id
    WHERE pa.utilisateur_id = $uid
    ORDER BY pa.date_ajout DESC
");

// Calculer le total
$sous_total = 0;
$articles   = [];
while ($art = $panier->fetch_assoc()) {
    $art['ligne_total'] = $art['prix'] * $art['quantite'];
    $sous_total += $art['ligne_total'];
    $articles[] = $art;
}
$livraison = ($sous_total >= 50) ? 0 : 5.90;
$total     = $sous_total + $livraison;

// Icônes emoji pour chaque produit
$emoji_map = [
    'rouge_levres.jpg'=>'💄','serum.jpg'=>'🧴','palette.jpg'=>'🎨',
    'parfum.jpg'=>'🌸','fond_teint.jpg'=>'🏺','mascara.jpg'=>'👁️',
    'eyeliner.jpg'=>'🖊️','blush.jpg'=>'🌷','creme.jpg'=>'🫙','huile.jpg'=>'💧'
];

$page_title = "Mon Panier - Beauty Store";
$page_css   = "panier";
include 'includes/header.php';
?>

<!-- Fil d'Ariane -->
<div class="breadcrumb">
    <a href="index.php">Accueil</a>
    <span>›</span>
    <strong>Mon Panier (<?= count($articles) ?>)</strong>
</div>

<div class="panier-container">

    <!-- ===== LISTE DES ARTICLES ===== -->
    <div>
        <h1 class="panier-titre">
            Mon Panier
            <span><?= count($articles) ?> article<?= count($articles) > 1 ? 's' : '' ?></span>
        </h1>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (empty($articles)): ?>
        <!-- Panier vide -->
        <div class="panier-vide">
            <div class="icon">🛍️</div>
            <h3>Votre panier est vide</h3>
            <p>Découvrez nos produits et ajoutez-les à votre panier.</p>
            <a href="produits.php" class="btn-rouge">Voir les produits</a>
        </div>

        <?php else: ?>
        <!-- Articles du panier -->
        <div class="panier-liste">
            <?php foreach ($articles as $art): ?>
            <div class="panier-article">

                <!-- Image produit -->
                <div class="article-img">
                    <?= $emoji_map[$art['image']] ?? '💋' ?>
                </div>

                <!-- Infos -->
                <div class="article-info">
                    <div class="article-nom">
                        <a href="produit.php?id=<?= $art['id'] ?>">
                            <?= htmlspecialchars($art['nom']) ?>
                        </a>
                    </div>
                    <div class="article-marque"><?= htmlspecialchars($art['marque']) ?></div>
                    <div class="article-prix-unit">€<?= number_format($art['prix'], 2, ',', '') ?> / unité</div>

                    <!-- Contrôle quantité -->
                    <form method="POST" class="quantite-form">
                        <input type="hidden" name="produit_id" value="<?= $art['id'] ?>">
                        <input type="hidden" name="maj_quantite" value="1">
                        <div class="quantite-control">
                            <button type="submit" name="quantite" value="<?= max(1, $art['quantite']-1) ?>">−</button>
                            <span class="nb"><?= $art['quantite'] ?></span>
                            <button type="submit" name="quantite" value="<?= $art['quantite']+1 ?>">+</button>
                        </div>
                    </form>
                </div>

                <!-- Total + Supprimer -->
                <div class="article-actions">
                    <span class="article-total">
                        €<?= number_format($art['ligne_total'], 2, ',', '') ?>
                    </span>
                    <a href="panier.php?supprimer=<?= $art['id'] ?>"
                       class="btn-supprimer"
                       onclick="return confirm('Supprimer cet article ?')"
                       title="Supprimer">✕</a>
                </div>

            </div>
            <?php endforeach; ?>
        </div><!-- fin panier-liste -->

        <!-- Bouton vider le panier -->
        <div style="margin-top:16px;text-align:right;">
            <a href="vider_panier.php"
               onclick="return confirm('Vider tout le panier ?')"
               style="color:var(--gris);font-size:13px;text-decoration:underline;">
               Vider le panier
            </a>
        </div>
        <?php endif; ?>
    </div>


    <!-- ===== RÉSUMÉ DE COMMANDE ===== -->
    <div class="resume-box">
        <h3>Mon Panier (<?= count($articles) ?>)</h3>

        <!-- Mini liste des articles -->
        <?php if (!empty($articles)): ?>
        <div class="resume-produits">
            <?php foreach ($articles as $art): ?>
            <div class="resume-produit">
                <div class="resume-produit-img">
                    <?= $emoji_map[$art['image']] ?? '💋' ?>
                    <span class="qte-badge"><?= $art['quantite'] ?></span>
                </div>
                <div class="resume-produit-info">
                    <div class="resume-produit-nom"><?= htmlspecialchars($art['nom']) ?></div>
                    <div class="resume-produit-prix">€<?= number_format($art['ligne_total'], 2, ',', '') ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Totaux -->
        <div class="resume-ligne">
            <span>Sous-total</span>
            <span>€<?= number_format($sous_total, 2, ',', '') ?></span>
        </div>
        <div class="resume-ligne">
            <span>Livraison</span>
            <?php if ($livraison == 0): ?>
                <span class="tag-gratuit">GRATUITE</span>
            <?php else: ?>
                <span>€<?= number_format($livraison, 2, ',', '') ?></span>
            <?php endif; ?>
        </div>
        <div class="resume-ligne total">
            <span>Total (TTC)</span>
            <span>€<?= number_format($total, 2, ',', '') ?></span>
        </div>

        <!-- Bouton commander -->
        <?php if (!empty($articles)): ?>
        <form method="POST">
            <input type="hidden" name="commander" value="1">
            <button type="submit" class="btn-commander">Commander</button>
        </form>
        <?php endif; ?>

        <a href="produits.php" class="btn-continuer">Continuer mes achats</a>

        <!-- Garanties -->
        <div class="garanties">
            <div class="garantie-item">🚚 Livraison gratuite dès 50€</div>
            <div class="garantie-item">🔒 Paiement sécurisé 100%</div>
            <div class="garantie-item">↩️ Retour facile sous 14 jours</div>
        </div>
    </div>

</div><!-- fin panier-container -->

<?php include 'includes/footer.php'; ?>
<script src="panier.js"></script>