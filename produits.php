<?php
// ============================================
// produits.php - Liste des produits avec filtres
// ============================================

session_start();
require_once 'includes/connexion.php';

// ---- RÉCUPÉRER LES FILTRES DE L'URL ----
$cat    = isset($_GET['cat'])    ? (int)$_GET['cat']            : 0;
$filtre = isset($_GET['filtre']) ? trim($_GET['filtre'])         : '';
$marque = isset($_GET['marque']) ? trim($_GET['marque'])         : '';
$prix_max = isset($_GET['prix_max']) ? (float)$_GET['prix_max'] : 200;
$tri    = isset($_GET['tri'])    ? trim($_GET['tri'])            : 'popularite';

// ---- CONSTRUIRE LA REQUÊTE SQL ----
$where  = [];
$params = [];
$types  = '';

if ($cat > 0) {
    $where[] = "p.categorie_id = ?";
    $params[] = $cat;
    $types  .= 'i';
}
if ($filtre === 'meilleure_vente') {
    $where[] = "p.est_meilleure_vente = 1";
}
if ($filtre === 'promo') {
    $where[] = "p.prix < 25";
}
if (!empty($marque)) {
    $where[] = "p.marque = ?";
    $params[] = $marque;
    $types  .= 's';
}
$where[] = "p.prix <= ?";
$params[] = $prix_max;
$types  .= 'd';

// Tri
$order = match($tri) {
    'prix_asc'  => 'p.prix ASC',
    'prix_desc' => 'p.prix DESC',
    'note'      => 'p.note_moyenne DESC',
    default     => 'p.nb_avis DESC'
};

$sql = "SELECT p.*, c.nom as categorie_nom
        FROM produits p
        LEFT JOIN categories c ON p.categorie_id = c.id";

if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY $order";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$produits = $stmt->get_result();

// Récupérer les catégories pour le filtre
$categories = $conn->query("SELECT * FROM categories");

// Récupérer les marques pour le filtre
$marques = $conn->query("SELECT DISTINCT marque FROM produits WHERE marque IS NOT NULL ORDER BY marque");

// Nom de la catégorie sélectionnée
$cat_nom = 'Tous les produits';
if ($cat > 0) {
    $res = $conn->query("SELECT nom FROM categories WHERE id=$cat");
    if ($r = $res->fetch_assoc()) $cat_nom = $r['nom'];
}

$emoji_map = [
    'rouge_levres.jpg'=>'💄','serum.jpg'=>'🧴','palette.jpg'=>'🎨',
    'parfum.jpg'=>'🌸','fond_teint.jpg'=>'🏺','mascara.jpg'=>'👁️',
    'eyeliner.jpg'=>'🖊️','blush.jpg'=>'🌷','creme.jpg'=>'🫙','huile.jpg'=>'💧'
];

$page_title = "$cat_nom - Beauty Store";
$page_css   = "produits";
include 'includes/header.php';
?>

<style>
.produits-container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 30px;
    align-items: start;
}
/* Sidebar filtres */
.filtres-sidebar {
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 24px;
    position: sticky;
    top: 100px;
}
.filtres-sidebar h3 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 20px;
}
.filtre-groupe {
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}
.filtre-groupe:last-child { border-bottom: none; margin-bottom: 0; }
.filtre-groupe h4 {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--gris-fonce);
    margin-bottom: 14px;
    display: flex;
    justify-content: space-between;
    cursor: pointer;
}
.filtre-groupe a {
    display: block;
    font-size: 13px;
    padding: 6px 0;
    color: var(--gris-fonce);
    transition: color 0.2s;
    border-radius: 4px;
}
.filtre-groupe a:hover, .filtre-groupe a.active { color: var(--rouge); }
.filtre-groupe a.active { font-weight: 700; }
.filtre-groupe label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    padding: 4px 0;
    cursor: pointer;
    color: var(--gris-fonce);
}
.filtre-groupe input[type="checkbox"] { accent-color: var(--rouge); }
.prix-range {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    color: var(--gris);
    margin-bottom: 8px;
}
input[type="range"] {
    width: 100%;
    accent-color: var(--rouge);
}
/* En-tête liste produits */
.produits-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}
.produits-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: 700;
}
.produits-header span { font-size: 13px; color: var(--gris); margin-left: 8px; font-family: 'Lato', sans-serif; font-weight: 400; }
.tri-select {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: var(--gris-fonce);
}
.tri-select select {
    padding: 8px 12px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 13px;
    font-family: 'Lato', sans-serif;
    outline: none;
    cursor: pointer;
}
/* Grille produits */
.produits-grille {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
@media (max-width: 1024px) { .produits-grille { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 768px) {
    .produits-container { grid-template-columns: 1fr; }
    .filtres-sidebar { position: static; display: none; }
    .produits-grille { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 480px) { .produits-grille { grid-template-columns: 1fr; } }
</style>

<!-- Fil d'Ariane -->
<div class="breadcrumb">
    <a href="index.php">Accueil</a>
    <span>›</span>
    <?php if ($cat > 0): ?>
        <a href="produits.php">Tous les produits</a>
        <span>›</span>
        <strong><?= htmlspecialchars($cat_nom) ?></strong>
    <?php else: ?>
        <strong>Tous les produits</strong>
    <?php endif; ?>
</div>

<div class="produits-container">

    <!-- ===== FILTRES LATÉRAUX ===== -->
    <aside class="filtres-sidebar">
        <h3>Filtrer par</h3>
        <form method="GET" id="formFiltres">

            <!-- Filtre catégories -->
            <div class="filtre-groupe">
                <h4>Catégories</h4>
                <a href="produits.php" class="<?= $cat==0 ? 'active' : '' ?>">
                    Tous
                </a>
                <?php $categories->data_seek(0); while ($c = $categories->fetch_assoc()): ?>
                <a href="produits.php?cat=<?= $c['id'] ?>&tri=<?= $tri ?>"
                   class="<?= $cat==$c['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($c['nom']) ?>
                </a>
                <?php endwhile; ?>
                <!-- Champ caché pour garder la catégorie -->
                <?php if ($cat > 0): ?>
                    <input type="hidden" name="cat" value="<?= $cat ?>">
                <?php endif; ?>
            </div>

            <!-- Filtre prix -->
            <div class="filtre-groupe">
                <h4>Prix</h4>
                <div class="prix-range">
                    <span>€0</span>
                    <span>€<span id="prixVal"><?= $prix_max ?></span></span>
                </div>
                <input type="range" name="prix_max" min="5" max="200" step="5"
                       value="<?= $prix_max ?>"
                       oninput="document.getElementById('prixVal').textContent=this.value">
            </div>

            <!-- Filtre marques -->
            <div class="filtre-groupe">
                <h4>Marques</h4>
                <?php while ($m = $marques->fetch_assoc()): ?>
                <label>
                    <input type="radio" name="marque"
                           value="<?= htmlspecialchars($m['marque']) ?>"
                           <?= $marque===$m['marque'] ? 'checked' : '' ?>>
                    <?= htmlspecialchars($m['marque']) ?>
                </label>
                <?php endwhile; ?>
                <label>
                    <input type="radio" name="marque" value="" <?= empty($marque) ? 'checked' : '' ?>>
                    Toutes les marques
                </label>
            </div>

            <!-- Bouton appliquer -->
            <button type="submit" class="btn-rouge" style="width:100%;padding:10px;">
                Appliquer les filtres
            </button>
            <a href="produits.php" style="display:block;text-align:center;margin-top:10px;font-size:12px;color:var(--gris);">
                Réinitialiser
            </a>

        </form>
    </aside>

    <!-- ===== LISTE DES PRODUITS ===== -->
    <div>
        <div class="produits-header">
            <h1>
                <?= htmlspecialchars($cat_nom) ?>
                <span>(<?= $produits->num_rows ?> produits)</span>
            </h1>
            <div class="tri-select">
                <span>Trier par :</span>
                <select onchange="window.location.href=this.value">
                    <option value="produits.php?cat=<?=$cat?>&marque=<?=$marque?>&prix_max=<?=$prix_max?>&tri=popularite"
                        <?= $tri==='popularite' ? 'selected' : '' ?>>Popularité</option>
                    <option value="produits.php?cat=<?=$cat?>&marque=<?=$marque?>&prix_max=<?=$prix_max?>&tri=prix_asc"
                        <?= $tri==='prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
                    <option value="produits.php?cat=<?=$cat?>&marque=<?=$marque?>&prix_max=<?=$prix_max?>&tri=prix_desc"
                        <?= $tri==='prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                    <option value="produits.php?cat=<?=$cat?>&marque=<?=$marque?>&prix_max=<?=$prix_max?>&tri=note"
                        <?= $tri==='note' ? 'selected' : '' ?>>Meilleures notes</option>
                </select>
            </div>
        </div>

        <?php if ($produits->num_rows === 0): ?>
            <div style="text-align:center;padding:60px;color:var(--gris);">
                <div style="font-size:50px;margin-bottom:16px;">🔍</div>
                <h3 style="font-family:'Playfair Display',serif;margin-bottom:10px;">Aucun produit trouvé</h3>
                <p>Essayez d'autres filtres.</p>
                <a href="produits.php" class="btn-rouge" style="margin-top:16px;display:inline-block;">Voir tous les produits</a>
            </div>
        <?php else: ?>
        <div class="produits-grille">
            <?php while ($prod = $produits->fetch_assoc()): ?>
            <div class="product-card">
                <a href="produit.php?id=<?= $prod['id'] ?>">
                    <div class="img-wrap">
                        <div style="font-size:70px;display:flex;align-items:center;justify-content:center;height:100%;background:linear-gradient(135deg,#fff5f7,#ffe0e8);">
                            <?= $emoji_map[$prod['image']] ?? '💋' ?>
                        </div>
                    </div>
                </a>
                <!-- Bouton favori -->
                <form method="POST" action="toggle_favori.php" style="position:absolute;top:10px;right:10px;">
                    <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                    <button type="submit" class="fav-btn">🤍</button>
                </form>

                <div class="card-body">
                    <a href="produit.php?id=<?= $prod['id'] ?>">
                        <div class="card-name"><?= htmlspecialchars($prod['nom']) ?></div>
                    </a>
                    <div style="font-size:11px;color:var(--gris);margin-bottom:4px;"><?= htmlspecialchars($prod['marque']) ?></div>
                    <div class="stars">
                        <?= str_repeat('★', round($prod['note_moyenne'])) ?><?= str_repeat('☆', 5-round($prod['note_moyenne'])) ?>
                        <span class="avis">(<?= $prod['nb_avis'] ?>)</span>
                    </div>
                </div>

                <div class="card-footer">
                    <span class="prix">€<?= number_format($prod['prix'], 2, ',', '') ?></span>
                    <form method="POST" action="ajouter_panier.php">
                        <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                        <input type="hidden" name="redirect" value="<?= urlencode($_SERVER['REQUEST_URI']) ?>">
                        <button type="submit" class="add-cart" title="Ajouter au panier">+</button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>

</div><!-- fin produits-container -->

<?php include 'includes/footer.php'; ?>