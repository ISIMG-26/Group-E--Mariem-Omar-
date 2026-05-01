<?php
// ============================================
// compte.php - Page Mon Compte
// ============================================

session_start();
require_once 'includes/connexion.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php?redirect=compte.php");
    exit;
}

$uid = $_SESSION['utilisateur_id'];
$message = '';
$erreur  = '';

// Récupérer les données de l'utilisateur
$stmt = $conn->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// ---- MISE À JOUR DES INFOS ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer'])) {

    $nom       = trim($_POST['nom_complet'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $adresse   = trim($_POST['adresse'] ?? '');
    $cp        = trim($_POST['code_postal'] ?? '');
    $ville     = trim($_POST['ville'] ?? '');
    $pays      = trim($_POST['pays'] ?? '');

    if (empty($nom) || empty($email)) {
        $erreur = "Le nom et l'email sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Email invalide.";
    } else {
        $stmt = $conn->prepare("
            UPDATE utilisateurs
            SET nom_complet=?, email=?, telephone=?, adresse=?, code_postal=?, ville=?, pays=?
            WHERE id=?
        ");
        $stmt->bind_param("sssssssi", $nom, $email, $telephone, $adresse, $cp, $ville, $pays, $uid);

        if ($stmt->execute()) {
            $_SESSION['utilisateur_nom'] = $nom;
            $message = "✅ Informations mises à jour avec succès !";
            // Recharger les données
            $user['nom_complet'] = $nom;
            $user['email']       = $email;
            $user['telephone']   = $telephone;
            $user['adresse']     = $adresse;
            $user['code_postal'] = $cp;
            $user['ville']       = $ville;
            $user['pays']        = $pays;
        } else {
            $erreur = "Erreur lors de la mise à jour.";
        }
        $stmt->close();
    }
}

// ---- CHANGEMENT DE MOT DE PASSE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changer_mdp'])) {
    $ancien  = $_POST['ancien_mdp'] ?? '';
    $nouveau = $_POST['nouveau_mdp'] ?? '';
    $conf    = $_POST['confirm_mdp'] ?? '';

    if (!password_verify($ancien, $user['mot_de_passe'])) {
        $erreur = "Ancien mot de passe incorrect.";
    } elseif (strlen($nouveau) < 6) {
        $erreur = "Le nouveau mot de passe doit faire au moins 6 caractères.";
    } elseif ($nouveau !== $conf) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } else {
        $hash = password_hash($nouveau, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE utilisateurs SET mot_de_passe=? WHERE id=?");
        $stmt->bind_param("si", $hash, $uid);
        $stmt->execute();
        $message = "✅ Mot de passe changé avec succès !";
        $stmt->close();
    }
}

$page_title = "Mon Compte - Beauty Store";
$page_css   = "compte";
include 'includes/header.php';
?>

<style>
/* ============================================
   PAGE MON COMPTE - VERSION CENTRÉE
   ============================================ */

/* Variables (si pas déjà définies) */
:root {
    --rouge: #c8102e;
    --rouge-fonce: #a00d25;
    --gris: #777;
    --gris-fonce: #333;
    --border: #eee;
    --noir: #111;
}

/* Container principal centré */
.compte-container {
    width: 100%;
    max-width: 1000px;
    margin: 60px auto;
    padding: 0 20px;

    display: flex;
    justify-content: center;
}

/* Contenu centré */
.compte-content {
    width: 100%;
    max-width: 700px;
}

/* Sections */
.compte-section {
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 30px;
    margin-bottom: 25px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.05);
}

/* Titres */
.compte-section h2 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
    text-align: center;
}

/* =========================
   AVATAR CENTRÉ
   ========================= */
.avatar-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
    text-align: center;
}

.avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #ffe0e8, #ffc2cc);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    font-weight: bold;
    border: 3px solid var(--rouge);
    color: var(--rouge);
}

.avatar-info h3 {
    font-size: 18px;
    font-weight: 700;
}

.avatar-info p {
    font-size: 13px;
    color: var(--gris);
}

/* =========================
   FORMULAIRE
   ========================= */
.form-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
}

.form-group-compte label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: var(--gris-fonce);
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-group-compte input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: all 0.2s;
}

.form-group-compte input:focus {
    border-color: var(--rouge);
    box-shadow: 0 0 0 3px rgba(200,16,46,0.08);
}

/* Bouton */
.btn-enregistrer {
    width: 100%;
    padding: 14px;
    background: var(--rouge);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-enregistrer:hover {
    background: var(--rouge-fonce);
    transform: translateY(-1px);
}

/* =========================
   ALERTES
   ========================= */
.alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.alert-success {
    background: #eafaf1;
    color: #27ae60;
    border: 1px solid #b7ebc6;
}

.alert-error {
    background: #fdecea;
    color: #e74c3c;
    border: 1px solid #f5c6cb;
}

/* =========================
   BREADCRUMB
   ========================= */
.breadcrumb {
    max-width: 700px;
    margin: 20px auto;
    padding: 0 20px;
    font-size: 13px;
    color: var(--gris);
    text-align: center;
}

.breadcrumb a {
    color: var(--gris);
    text-decoration: none;
}

.breadcrumb a:hover {
    color: var(--rouge);
}

.breadcrumb span {
    margin: 0 5px;
}

/* =========================
   RESPONSIVE
   ========================= */
@media (max-width: 768px) {
    .compte-container {
        margin: 30px auto;
    }

    .compte-section {
        padding: 20px;
    }
}
</style>

<!-- Fil d'Ariane -->
<div class="breadcrumb">
    <a href="index.php">Accueil</a>
    <span>›</span>
    <strong>Mon compte</strong>
    <span>›</span>
    Informations
</div>

<div class="compte-container">

  

    <!-- Contenu principal -->
    <div class="compte-content">

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <!-- ===== SECTION INFORMATIONS ===== -->
        <div class="compte-section">
            <h2>Informations personnelles</h2>

            <!-- Avatar -->
            <div class="avatar-section">
                <div class="avatar">
                    <?= mb_strtoupper(mb_substr($user['nom_complet'], 0, 1)) ?>
                </div>
                <div class="avatar-info">
                    <h3><?= htmlspecialchars($user['nom_complet']) ?></h3>
                    <p>Membre depuis <?= date('F Y', strtotime($user['date_inscription'])) ?></p>
                </div>
            </div>

            <!-- Formulaire mise à jour -->
            <form method="POST">
                <div class="form-grid">

                    <div class="form-group-compte">
                        <label>Nom complet</label>
                        <input type="text" name="nom_complet"
                               value="<?= htmlspecialchars($user['nom_complet']) ?>" required>
                    </div>

                    <div class="form-group-compte">
                        <label>Email</label>
                        <input type="email" name="email"
                               value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div class="form-group-compte">
                        <label>Numéro de téléphone</label>
                        <input type="tel" name="telephone"
                               value="<?= htmlspecialchars($user['telephone'] ?? '') ?>">
                    </div>

                    <div class="form-group-compte">
                        <label>Pays</label>
                        <input type="text" name="pays"
                               value="<?= htmlspecialchars($user['pays'] ?? 'France') ?>">
                    </div>

                    <div class="form-group-compte form-group-full">
                        <label>Adresse</label>
                        <input type="text" name="adresse"
                               value="<?= htmlspecialchars($user['adresse'] ?? '') ?>">
                    </div>

                    <div class="form-group-compte">
                        <label>Code Postal</label>
                        <input type="text" name="code_postal"
                               value="<?= htmlspecialchars($user['code_postal'] ?? '') ?>">
                    </div>

                    <div class="form-group-compte">
                        <label>Ville</label>
                        <input type="text" name="ville"
                               value="<?= htmlspecialchars($user['ville'] ?? '') ?>">
                    </div>

                </div><!-- fin form-grid -->

                <br>
                <button type="submit" name="enregistrer" class="btn-enregistrer">
                    Enregistrer les modifications
                </button>
            </form>
        </div>


       
       

    </div><!-- fin compte-content -->
</div><!-- fin compte-container -->

<?php include 'includes/footer.php'; ?>