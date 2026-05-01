// ============================================
// js/panier.js
// JavaScript de la page panier
// ============================================

// Auto-soumettre le formulaire quand on change la quantité
// (les boutons + et - soumettent directement le formulaire)

// Animation de suppression d'article
document.querySelectorAll('.btn-supprimer').forEach(btn => {
    btn.addEventListener('click', function(e) {
        const article = this.closest('.panier-article');
        if (article) {
            article.style.opacity = '0.5';
            article.style.transition = 'opacity 0.3s';
        }
    });
});

// Confirmation avant de vider le panier
const btnVider = document.querySelector('a[href="vider_panier.php"]');
if (btnVider) {
    btnVider.addEventListener('click', function(e) {
        if (!confirm('Êtes-vous sûr de vouloir vider tout le panier ?')) {
            e.preventDefault();
        }
    });
}