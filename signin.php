<?php

session_start();
require_once 'includes/connexion.php';

// Si déjà connecté → rediriger
if (isset($_SESSION['utilisateur_id'])) {
    header("Location: index.php");
    exit;
}

$erreur  = '';
$donnees = ['nom'=>'','email'=>'','telephone'=>''];

// ---- TRAITEMENT DU FORMULAIRE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer les données
    $nom       = trim($_POST['nom_complet'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $mdp       = $_POST['mot_de_passe'] ?? '';
    $mdp2      = $_POST['confirmer_mdp'] ?? '';
    $cgu       = isset($_POST['cgu']);

    $donnees = ['nom'=>$nom, 'email'=>$email, 'telephone'=>$telephone];

    // Validations
    if (empty($nom) || empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";

    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";

    } elseif ($mdp !== $mdp2) {
        $erreur = "Les mots de passe ne correspondent pas.";

    } elseif (!$cgu) {
        $erreur = "Vous devez accepter les conditions générales.";

    } else {
        // Vérifier si email déjà utilisé
        $check = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $erreur = "Cette adresse email est déjà utilisée.";
        } else {
            // Hasher le mot de passe (sécurisé)
            $hash = password_hash($mdp, PASSWORD_BCRYPT);

            // Insérer l'utilisateur
            $stmt = $conn->prepare(
                "INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, telephone) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssss", $nom, $email, $hash, $telephone);

            if ($stmt->execute()) {
                // Succès → rediriger vers login avec message
                $_SESSION['succes_inscription'] = "✅ Compte créé ! Vous pouvez maintenant vous connecter.";
                header("Location: login.php");
                exit;
            } else {
                $erreur = "Erreur lors de la création du compte. Réessayez.";
            }
            $stmt->close();
        }
        $check->close();
    }
}

$page_title = "Créer un compte - Beauty Store";
$page_css   = "signin";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box">

        <!-- Logo -->
        <div class="auth-logo">
            <span class="logo-main">BEAUTY STORE</span>
            <span class="logo-sub">POUR FEMMES</span>
        </div>

        <h2>Créer un compte</h2>
        <p class="sous-titre">Rejoignez-nous pour profiter de tous nos avantages.</p>

        <!-- Message d'erreur -->
        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <!-- FORMULAIRE D'INSCRIPTION -->
        <form method="POST" id="formSignin" novalidate>

            <div class="form-group">
                <label for="nom_complet">Nom complet *</label>
                <input type="text" id="nom_complet" name="nom_complet"
                       placeholder="Prénom Nom"
                       value="<?= htmlspecialchars($donnees['nom']) ?>"
                       required>
                <span class="field-error" id="err-nom"></span>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email"
                           placeholder="votre@email.com"
                           value="<?= htmlspecialchars($donnees['email']) ?>"
                           required>
                    <span class="field-error" id="err-email"></span>
                </div>
                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone"
                           placeholder="+33 6 ..."
                           value="<?= htmlspecialchars($donnees['telephone']) ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe * (min. 6 caractères)</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe"
                       placeholder="••••••••"
                       required oninput="calculerForce(this.value)">
                <!-- Barre de force du mot de passe -->
                <div class="force-mdp">
                    <div class="force-mdp-bar" id="forceBarre"></div>
                </div>
                <div class="force-label" id="forceLabel"></div>
                <span class="field-error" id="err-mdp"></span>
            </div>

            <div class="form-group">
                <label for="confirmer_mdp">Confirmer le mot de passe *</label>
                <input type="password" id="confirmer_mdp" name="confirmer_mdp"
                       placeholder="••••••••" required>
                <span class="field-error" id="err-mdp2"></span>
            </div>

            <!-- Conditions générales -->
            <div class="cgu">
                <input type="checkbox" id="cgu" name="cgu" required>
                <label for="cgu">
                    J'accepte les <a href="#" class="lien-rouge">conditions générales</a>
                    et la <a href="#" class="lien-rouge">politique de confidentialité</a>.
                </label>
            </div>

            <button type="submit" class="btn-submit">Créer mon compte</button>
        </form>

        <div class="auth-footer">
            Déjà un compte ? <a href="login.php">Se connecter</a>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="signin.js"></script> 