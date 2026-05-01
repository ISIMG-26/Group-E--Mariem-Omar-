// js/signin.js
// Validation et barre de force du mot de passe
// ============================================

// ---- BARRE DE FORCE DU MOT DE PASSE ----
function calculerForce(mdp) {
    const barre  = document.getElementById('forceBarre');
    const label  = document.getElementById('forceLabel');

    let force = 0;
    if (mdp.length >= 6)  force += 25;  // Longueur minimale
    if (mdp.length >= 10) force += 15;  // Longueur bonne
    if (/[A-Z]/.test(mdp)) force += 20; // Majuscule
    if (/[0-9]/.test(mdp)) force += 20; // Chiffre
    if (/[^A-Za-z0-9]/.test(mdp)) force += 20; // Caractère spécial

    barre.style.width = force + '%';

    if (force < 40) {
        barre.style.background = '#e74c3c'; // Rouge = faible
        label.textContent = 'Faible';
        label.style.color = '#e74c3c';
    } else if (force < 70) {
        barre.style.background = '#f39c12'; // Orange = moyen
        label.textContent = 'Moyen';
        label.style.color = '#f39c12';
    } else {
        barre.style.background = '#27ae60'; // Vert = fort
        label.textContent = 'Fort';
        label.style.color = '#27ae60';
    }
}

// ---- VALIDATION DU FORMULAIRE ----
document.getElementById('formSignin').addEventListener('submit', function(e) {
    let valide = true;

    const nom  = document.getElementById('nom_complet').value.trim();
    const email = document.getElementById('email').value.trim();
    const mdp  = document.getElementById('mot_de_passe').value;
    const mdp2 = document.getElementById('confirmer_mdp').value;

    // Effacer les messages
    ['err-nom','err-email','err-mdp','err-mdp2'].forEach(id => {
        document.getElementById(id).textContent = '';
    });

    // Valider le nom
    if (!nom) {
        document.getElementById('err-nom').textContent = 'Veuillez saisir votre nom.';
        valide = false;
    }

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
    if (mdp.length < 6) {
        document.getElementById('err-mdp').textContent = 'Minimum 6 caractères.';
        valide = false;
    }

    // Confirmer le mot de passe
    if (mdp !== mdp2) {
        document.getElementById('err-mdp2').textContent = 'Les mots de passe ne correspondent pas.';
        valide = false;
    }

    if (!valide) e.preventDefault();
}); 