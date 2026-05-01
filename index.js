

// ---- SLIDER AUTOMATIQUE ----
let slideActuel = 0;
const slider = document.getElementById('heroSlider');
const dots    = document.querySelectorAll('.dot');

// Aller à un slide précis
function goToSlide(index) {
    slideActuel = index;
    slider.style.transform = `translateX(-${index * 100}%)`;

    // Mettre à jour les points actifs
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

// Avancer au slide suivant
function slideNext() {
    const total = dots.length;
    goToSlide((slideActuel + 1) % total);
}

// Lancer le défilement automatique toutes les 4 secondes
const autoSlide = setInterval(slideNext, 4000);

// Stopper si l'utilisateur clique manuellement
dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
        clearInterval(autoSlide);
        goToSlide(i);
    });
});