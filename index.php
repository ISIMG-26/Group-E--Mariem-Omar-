<?php
// ============================================
// index.php - Page d'accueil
// ============================================

session_start();
require_once 'includes/connexion.php';

$page_title = "Beauty Store - Accueil";
$page_css   = "index";

// Récupérer les catégories
$categories = $conn->query("SELECT * FROM categories LIMIT 6");

// Récupérer les meilleures ventes
$meilleures_ventes = $conn->query("SELECT * FROM produits WHERE est_meilleure_vente = 1 LIMIT 4");

// Récupérer les produits récents
$nouveautes = $conn->query("SELECT * FROM produits ORDER BY date_ajout DESC LIMIT 4");

// Inclure l'en-tête
include 'includes/header.php';
?>

<!-- ============ BANNIÈRE HERO ============ -->
<div class="hero">
    <div class="hero-slider" id="heroSlider">

        <!-- Slide 1 -->
        <div class="hero-slide">
            <div class="hero-text">
                <p class="hero-label">✨ Nouvelle Collection</p>
                <h1>Révélez votre beauté</h1>
                <p>Découvrez nos produits soigneusement sélectionnés pour sublimer votre beauté naturelle.</p>
                <a href="produits.php" class="btn-rouge">Découvrir maintenant</a>
            </div>
            <div class="hero-image">
                <!-- Image décorative beauté -->
                <div style="width:340px;height:260px;background:linear-gradient(135deg,#ffe0e6,#ffc2cc);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:80px;">
                    <img src="./assets/banner3.png" alt="IMG1"/>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="hero-slide">
            <div class="hero-text">
                <p class="hero-label">🌸 Soins Premium</p>
                <h1>Prenez soin de vous</h1>
                <p>Des soins de beauté de haute qualité pour une peau éclatante au quotidien.</p>
                <a href="produits.php?cat=soins" class="btn-rouge">Voir les soins</a>
            </div>
            <div class="hero-image">
                <div style="width:340px;height:260px;background:linear-gradient(135deg,#fce4ec,#f8bbd0);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:80px;">
                    <img src="./assets/skincare.png" alt="img2"/>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="hero-slide">
            <div class="hero-text">
                <p class="hero-label">🚚 Offre Spéciale</p>
                <h1>Livraison gratuite dès 50€</h1>
                <p>Profitez de la livraison offerte sur toutes vos commandes à partir de 50€.</p>
                <a href="produits.php?filtre=promo" class="btn-rouge">Voir les promotions</a>
            </div>
            <div class="hero-image">
                <div style="width:340px;height:260px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:80px;">
                   <img src="./assets/img3.png"/>
                </div>
            </div>
        </div>

    </div><!-- fin hero-slider -->

    <!-- Points de navigation -->
    <div class="slider-dots">
        <button class="dot active" onclick="goToSlide(0)"></button>
        <button class="dot"        onclick="goToSlide(1)"></button>
        <button class="dot"        onclick="goToSlide(2)"></button>
    </div>
</div><!-- fin hero -->


<!-- ============ CATÉGORIES ============ -->
<div class="section">
    <div class="section-header">
        <h2>Catégories</h2>
        <a href="categories.php" class="voir-tout">Voir tout →</a>
    </div>

    <div class="categories-grid">
        <?php
        // Icônes et couleurs pour chaque catégorie
        $icones = ['./assets/iconmakeup.png', './assets/visage.png', './assets/iconparfum.png', './assets/iconhaircare.png', './assets/iconbodycare.png', './assets/iconacess (1).png'];
        $i = 0;
        $categories->data_seek(0);
        while ($cat = $categories->fetch_assoc()):
        ?>
        <a href="produits.php?cat=<?= $cat['id'] ?>" class="categorie-card">
            <div class="icone">
    <img src="<?= $icones[$i] ?? './assets/default.png' ?>" alt="categorie">
</div>
            <span><?= htmlspecialchars($cat['nom']) ?></span>
        </a>
        <?php $i++; endwhile; ?>
    </div>
</div>


<!-- ============ MEILLEURES VENTES ============ -->
<div class="section">
    <div class="section-header">
        <h2>Nos meilleures ventes</h2>
        <a href="produits.php?filtre=meilleure_vente" class="voir-tout">Voir tout →</a>
    </div>

    <div class="products-grid">
        <?php while ($prod = $meilleures_ventes->fetch_assoc()): ?>
        <div class="product-card">
            <!-- Image produit -->
            <div class="img-wrap">
                <div class="product-img">
    <img src="assets/<?= htmlspecialchars($prod['image']) ?>" alt="<?= htmlspecialchars($prod['nom']) ?>">
</div>
                <!-- Bouton favori -->
                <form method="POST" action="toggle_favori.php" style="display:inline;">
                    <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                    <button type="submit" class="fav-btn" title="Ajouter aux favoris"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-icon lucide-heart"><path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"/></svg>  </button>
                </form>
            </div>

            <!-- Infos produit -->
            <div class="card-body">
                <div class="card-name"><?= htmlspecialchars($prod['nom']) ?></div>
                <div class="stars">
                    <?= str_repeat('★', round($prod['note_moyenne'])) ?><?= str_repeat('☆', 5 - round($prod['note_moyenne'])) ?>
                    <span class="avis">(<?= $prod['nb_avis'] ?>)</span>
                </div>
            </div>

            <div class="card-footer">
                <span class="prix">€<?= number_format($prod['prix'], 2, ',', '') ?></span>
                <!-- Bouton ajouter au panier -->
                <form method="POST" action="ajouter_panier.php">
                    <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                    <button type="submit" class="add-cart" title="Ajouter au panier"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>


<!-- ============ BANNIÈRE PROMO ============ -->
<div class="section" style="padding-top:0;">
    <div class="promo-banner">
        <div class="promo-text">
            <p>OFFRE LIMITÉE</p>
            <h2>-20% sur tous<br>les parfums</h2>
            <a href="produits.php?cat=3" class="btn-blanc-outline">Profiter de l'offre</a>
        </div>
        <div style="width:200px; heigth: 200px;"><img src="./assets/parfunn.png" /></div>
    </div>
</div>


<!-- ============ NOUVEAUTÉS ============ -->
<div class="section">
    <div class="section-header">
        <h2>Nouveautés</h2>
        <a href="produits.php?filtre=nouveau" class="voir-tout">Voir tout →</a>
    </div>

    <div class="products-grid">
        <?php while ($prod = $nouveautes->fetch_assoc()): ?>
        <div class="product-card">
            <div class="img-wrap">
                <div class="product-img">
    <img src="assets/<?= htmlspecialchars($prod['image']) ?>" alt="<?= htmlspecialchars($prod['nom']) ?>">
</div>
                <form method="POST" action="toggle_favori.php" style="display:inline;">
                    <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                    <button type="submit" class="fav-btn"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-icon lucide-heart"><path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"/></svg></button>
                </form>
            </div>
            <div class="card-body">
                <div class="card-name"><?= htmlspecialchars($prod['nom']) ?></div>
                <div class="stars">
                    <?= str_repeat('★', round($prod['note_moyenne'])) ?><?= str_repeat('☆', 5 - round($prod['note_moyenne'])) ?>
                    <span class="avis">(<?= $prod['nb_avis'] ?>)</span>
                </div>
            </div>
            <div class="card-footer">
                <span class="prix">€<?= number_format($prod['prix'], 2, ',', '') ?></span>
                <form method="POST" action="ajouter_panier.php">
                    <input type="hidden" name="produit_id" value="<?= $prod['id'] ?>">
                    <button type="submit" class="add-cart"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>


<!-- ============ AVANTAGES ============ -->
<div class="section">
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;text-align:center;">
        <div style="padding:30px;border:1px solid var(--border);border-radius:12px;">
            <div style="font-size:40px;margin-bottom:12px;">🚚</div>
            <h3 style="font-weight:700;margin-bottom:8px;">Livraison gratuite</h3>
            <p style="color:var(--gris);font-size:13px;">Sur toutes commandes dès 50€</p>
        </div>
        <div style="padding:30px;border:1px solid var(--border);border-radius:12px;">
            <div style="font-size:40px;margin-bottom:12px;">🔒</div>
            <h3 style="font-weight:700;margin-bottom:8px;">Paiement sécurisé</h3>
            <p style="color:var(--gris);font-size:13px;">Transactions 100% sécurisées</p>
        </div>
        <div style="padding:30px;border:1px solid var(--border);border-radius:12px;">
            <div style="font-size:40px;margin-bottom:12px;">↩️</div>
            <h3 style="font-weight:700;margin-bottom:8px;">Retour facile</h3>
            <p style="color:var(--gris);font-size:13px;">Retour sous 14 jours</p>
        </div>
    </div>
</div>


<?php include 'includes/footer.php'; ?>

<!-- JavaScript pour le slider -->
<script src="index.js"></script> 