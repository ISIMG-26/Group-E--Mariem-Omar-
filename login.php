<?php
// ============================================
// login.php - Page de connexion
// ============================================

session_start();
require_once 'includes/connexion.php';

// Si déjà connecté → rediriger
if (isset($_SESSION['utilisateur_id'])) {
    header("Location: index.php");
    exit;
}

$erreur  = '';
$succes  = '';
$email   = '';

// ---- TRAITEMENT DU FORMULAIRE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer et nettoyer les données
    $email   = trim($_POST['email'] ?? '');
    $mdp     = $_POST['mot_de_passe'] ?? '';

    // Vérifications de base
    if (empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";

    } else {
        // Chercher l'utilisateur dans la base
        $stmt = $conn->prepare("SELECT id, nom_complet, mot_de_passe FROM utilisateurs WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Vérifier le mot de passe (hash sécurisé)
            if (password_verify($mdp, $user['mot_de_passe'])) {
                // ✅ Connexion réussie → créer la session
                $_SESSION['utilisateur_id']  = $user['id'];
                $_SESSION['utilisateur_nom'] = $user['nom_complet'];

                // Rediriger vers la page précédente ou l'accueil
                $redirect = $_GET['redirect'] ?? 'index.php';
                header("Location: " . $redirect);
                exit;
            } else {
                $erreur = "Email ou mot de passe incorrect.";
            }
        } else {
            $erreur = "Aucun compte trouvé avec cet email.";
        }
        $stmt->close();
    }
}

// Afficher les messages passés en session
if (isset($_SESSION['succes_inscription'])) {
    $succes = $_SESSION['succes_inscription'];
    unset($_SESSION['succes_inscription']);
}

$page_title = "Connexion - Beauty Store";
$page_css   = "login";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box">

        <!-- Logo -->
        <div class="auth-logo">
            <span class="logo-main">BEAUTY STORE</span>
            <span class="logo-sub">POUR FEMMES</span>
        </div>

        <h2>Se connecter</h2>
        <p class="sous-titre">Bienvenue ! Connectez-vous à votre compte.</p>

        <!-- Messages de succès / erreur -->
        <?php if ($succes): ?>
            <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <!-- FORMULAIRE DE CONNEXION -->
        <form method="POST" id="formLogin" novalidate>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email"
                       placeholder="votre@email.com"
                       value="<?= htmlspecialchars($email) ?>"
                       required>
                <span class="field-error" id="err-email"></span>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe"
                       placeholder="••••••••"
                       required>
                <span class="field-error" id="err-mdp"></span>
            </div>

            <div class="options-mdp">
                <label>
                    <input type="checkbox" name="souvenir">
                    Se souvenir de moi
                </label>
                <a href="mot_de_passe_oublie.php" class="lien-rouge">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn-submit">Se connecter</button>
        </form>

        <div class="separateur">ou</div>

        <div class="auth-footer">
            Pas encore de compte ?
            <a href="signin.php">Créer un compte</a>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="login.js"></script>