
// js/login.js
// Validation côté client du formulaire de connexion
// ============================================

document.getElementById('formLogin').addEventListener('submit', function(e) {
    let valide = true;

    const email = document.getElementById('email').value.trim();
    const mdp   = document.getElementById('mot_de_passe').value;

    // Effacer les anciens messages d'erreur
    document.getElementById('err-email').textContent = '';
    document.getElementById('err-mdp').textContent   = '';

    // Valider l'email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email) {
        document.getElementById('err-email').textContent = 'Veuillez saisir votre email.';
        valide = false;
    } else if (!emailRegex.test(email)) {
        document.getElementById('err-email').textContent = 'Format d\'email invalide.';
        valide = false;
    }

    // Valider le mot de passe
    if (!mdp) {
        document.getElementById('err-mdp').textContent = 'Veuillez saisir votre mot de passe.';
        valide = false;
    }

    // Bloquer l'envoi si erreurs
    if (!valide) e.preventDefault();
});