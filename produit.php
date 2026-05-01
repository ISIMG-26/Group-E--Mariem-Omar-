<?php
// ============================================
// produit.php - Fiche produit détaillée
// ============================================

session_start();
require_once 'includes/connexion.php';

// Récupérer l'ID produit
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header("Location: produits.php"); exit; }

// Récupérer le produit
$stmt = $conn->prepare("
    SELECT p.*, c.nom as categorie_nom, c.id as categorie_id
    FROM produits p
    LEFT JOIN categories c ON p.categorie_id = c.id
    WHERE p.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$prod = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$prod) { header("Location: produits.php"); exit; }

// Produits similaires
$similaires = $conn->query("
    SELECT * FROM produits
    WHERE categorie_id={$prod['categorie_id']} AND id != $id
    LIMIT 4
");

$emoji_map = [
    'rouge_levres.jpg'=>'💄','serum.jpg'=>'🧴','palette.jpg'=>'🎨',
    'parfum.jpg'=>'🌸','fond_teint.jpg'=>'🏺','mascara.jpg'=>'👁️',
    'eyeliner.jpg'=>'🖊️','blush.jpg'=>'🌷','creme.jpg'=>'🫙','huile.jpg'=>'💧'
];
$emoji = $emoji_map[$prod['image']] ?? '💋';

$page_title = htmlspecialchars($prod['nom']) . " - Beauty Store";
$page_css   = "produit";
include 'includes/header.php';
?>

<style>
.produit-container {
    max-width: 1100px;
    margin: 20px auto;
    padding: 0 20px;
}
.produit-detail {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: start;
    margin-bottom: 60px;
}
/* Zone image */
.produit-galerie { }
.produit-img-principale {
    width: 100%;
    aspect-ratio: 1;
    background: linear-gradient(135deg, #fff5f7, #ffe0e8);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 140px;
    margin-bottom: 16px;
    border: 1px solid var(--border);
}
.miniatures {
    display: flex;
    gap: 12px;
}
.miniature {
    width: 70px; height: 70px;
    border-radius: 8px;
    background: var(--gris-clair);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    border: 2px solid var(--border);
    cursor: pointer;
    transition: border-color 0.2s;
}
.miniature:hover, .miniature.active { border-color: var(--rouge); }
/* Infos produit */
.produit-info { }
.produit-marque {
    font-size: 12px;
    letter-spacing: 2px;
    color: var(--rouge);
    text-transform: uppercase;
    font-weight: 700;
    margin-bottom: 8px;
}
.produit-nom {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 16px;
    color: var(--noir);
}
.produit-note {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
}
.produit-note .stars { font-size: 18px; }
.produit-note span { font-size: 13px; color: var(--gris); }
.produit-prix {
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    font-weight: 700;
    color: var(--rouge);
    margin-bottom: 16px;
}
.produit-desc {
    font-size: 14px;
    color: var(--gris-fonce);
    line-height: 1.8;
    margin-bottom: 24px;
    padding-bottom: 24px;
    border-bottom: 1px solid var(--border);
}
/* Couleurs */
.couleurs-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--gris-fonce);
    margin-bottom: 12px;
}
.couleurs {
    display: flex;
    gap: 10px;
    margin-bottom: 24px;
}
.couleur-btn {
    width: 28px; height: 28px;
    border-radius: 50%;
    border: 2px solid transparent;
    cursor: pointer;
    transition: transform 0.2s;
}
.couleur-btn:hover, .couleur-btn.active {
    border-color: var(--noir);
    transform: scale(1.15);
}
/* Quantité */
.qte-section {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 24px;
}
.qte-section label { font-size: 13px; font-weight: 700; color: var(--gris-fonce); }
.qte-control {
    display: flex;
    align-items: center;
    border: 1px solid var(--border);
    border-radius: 8px;
    overflow: hidden;
}
.qte-control button {
    width: 36px; height: 40px;
    background: var(--gris-clair);
    border: none;
    font-size: 18px;
    cursor: pointer;
    font-weight: 700;
    transition: background 0.2s;
}
.qte-control button:hover { background: var(--border); }
.qte-control input {
    width: 50px;
    text-align: center;
    border: none;
    border-left: 1px solid var(--border);
    border-right: 1px solid var(--border);
    font-size: 15px;
    font-weight: 700;
    outline: none;
}
/* Boutons actions */
.actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.btn-panier {
    padding: 15px;
    background: var(--rouge);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    font-family: 'Lato', sans-serif;
    transition: background 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-panier:hover { background: var(--rouge-fonce); }
.btn-favori-large {
    padding: 14px;
    background: white;
    color: var(--noir);
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    font-family: 'Lato', sans-serif;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-favori-large:hover { border-color: var(--rouge); color: var(--rouge); }
/* Garanties */
.garanties-produit {
    display: flex;
    gap: 20px;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
    font-size: 12px;
    color: var(--gris-fonce);
}
.garantie { display: flex; align-items: center; gap: 6px; }
/* Produits similaires */
.similaires { margin-top: 60px; }
.similaires h2 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 24px;
}
.similaires-grid {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 20px;
}
@media (max-width: 900px) {
    .produit-detail { grid-template-columns: 1fr; gap: 30px; }
    .similaires-grid { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 480px) { .similaires-grid { grid-template-columns: repeat(2,1fr); gap: 12px; } }
</style>

<!-- Fil d'Ariane -->
<div class="breadcrumb">
    <a href="index.php">Accueil</a> <span>›</span>
    <a href="produits.php">Produits</a> <span>›</span>
    <a href="produits.php?cat=<?= $prod['categorie_id'] ?>"><?= htmlspecialchars($prod['categorie_nom']) ?></a> <span>›</span>
    <strong><?= htmlspecialchars($prod['nom']) ?></strong>
</div>

<div class="produit-container">
    <div class="produit-detail">

        <!-- ===== GALERIE ===== -->
        <div class="produit-galerie">
            <div class="produit-img-principale"><?= $emoji ?></div>
            <div class="miniatures">
                <div class="miniature active"><?= $emoji ?></div>
                <div class="miniature">🌷</div>
                <div class="miniature">✨</div>
            </div>
        </div>

        <!-- ===== INFOS PRODUIT ===== -->
        <div class="produit-info">
            <div class="produit-marque"><?= htmlspecialchars($prod['marque']) ?></div>
            <h1 class="produit-nom"><?= htmlspecialchars($prod['nom']) ?></h1>

            <div class="produit-note">
                <span class="stars">
                    <?= str_repeat('★', round($prod['note_moyenne'])) ?><?= str_repeat('☆', 5-round($prod['note_moyenne'])) ?>
                </span>
                <span><?= number_format($prod['note_moyenne'], 1) ?>/5</span>
                <span>(<?= $prod['nb_avis'] ?> avis)</span>
            </div>

            <div class="produit-prix">€<?= number_format($prod['prix'], 2, ',', '') ?></div>

            <p class="produit-desc"><?= htmlspecialchars($prod['description']) ?></p>

            <!-- Sélecteur de couleur -->
            <div class="couleurs-label">Couleur : <strong>Rouge Classique</strong></div>
            <div class="couleurs">
                <div class="couleur-btn active" style="background:#C8102E;" title="Rouge Classique"></div>
                <div class="couleur-btn" style="background:#E91E8C;" title="Rose Vif"></div>
                <div class="couleur-btn" style="background:#8B0000;" title="Bordeaux"></div>
                <div class="couleur-btn" style="background:#FF7B7B;" title="Corail"></div>
                <div class="couleur-btn" style="background:#222;" title="Brun Profond"></div>
            </div>

            <!-- Quantité -->
            <div class="qte-section">
                <label>Quantité :</label>
                <div class="qte-control">
                    <button type="button" onclick="changerQte(-1)">−</button>
                    <input type="number" id="quantite" value="1" min="1" max="<?= $prod['stock'] ?>">
                    <button type="button" onclick="changerQte(1)"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></button>
                </div>
                <span style="font-size:12px;color:var(--gris);">Stock : <?= $prod['stock'] ?></span>
            </div>

            <!-- Boutons -->
            <div class="actions">
                <form method="POST" action="ajouter_panier.php">
                    <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                    <input type="hidden" name="quantite" id="hidden_qte" value="1">
                    <input type="hidden" name="redirect" value="produit.php?id=<?= $id ?>">
                    <button type="submit" class="btn-panier">
                        🛒 Ajouter au panier
                    </button>
                </form>

                <form method="POST" action="toggle_favori.php">
                    <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                    <input type="hidden" name="redirect" value="produit.php?id=<?= $id ?>">
                    <button type="submit" class="btn-favori-large">
                        🤍 Ajouter aux favoris
                    </button>
                </form>
            </div>

            <!-- Garanties -->
            <div class="garanties-produit">
                <div class="garantie">🚚 Livraison gratuite dès 50€</div>
                <div class="garantie">🔒 Paiement sécurisé</div>
                <div class="garantie">↩️ Retour 14 jours</div>
            </div>
        </div>

    </div><!-- fin produit-detail -->

    <!-- ===== PRODUITS SIMILAIRES ===== -->
    <?php if ($similaires->num_rows > 0): ?>
    <div class="similaires">
        <h2>Vous aimerez aussi</h2>
        <div class="similaires-grid">
            <?php while ($sim = $similaires->fetch_assoc()): ?>
            <div class="product-card">
                <a href="produit.php?id=<?= $sim['id'] ?>">
                    <div class="img-wrap">
                        <div style="font-size:60px;display:flex;align-items:center;justify-content:center;height:100%;background:linear-gradient(135deg,#fff5f7,#ffe0e8);">
                            <?= $emoji_map[$sim['image']] ?? '💋' ?>
                        </div>
                    </div>
                </a>
                <div class="card-body">
                    <a href="produit.php?id=<?= $sim['id'] ?>">
                        <div class="card-name"><?= htmlspecialchars($sim['nom']) ?></div>
                    </a>
                    <div class="stars">
                        <?= str_repeat('★', round($sim['note_moyenne'])) ?><?= str_repeat('☆', 5-round($sim['note_moyenne'])) ?>
                    </div>
                </div>
                <div class="card-footer">
                    <span class="prix">€<?= number_format($sim['prix'], 2, ',', '') ?></span>
                    <form method="POST" action="ajouter_panier.php">
                        <input type="hidden" name="produit_id" value="<?= $sim['id'] ?>">
                        <button type="submit" class="add-cart"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>

</div><!-- fin produit-container -->

<?php include 'includes/footer.php'; ?>
<script>
// Contrôle de la quantité
function changerQte(delta) {
    const input = document.getElementById('quantite');
    const hidden = document.getElementById('hidden_qte');
    let val = parseInt(input.value) + delta;
    val = Math.max(1, Math.min(val, <?= $prod['stock'] ?>));
    input.value = val;
    if(hidden) hidden.value = val;
}
document.getElementById('quantite').addEventListener('change', function() {
    const hidden = document.getElementById('hidden_qte');
    if(hidden) hidden.value = this.value;
});

// Couleurs
document.querySelectorAll('.couleur-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.couleur-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>