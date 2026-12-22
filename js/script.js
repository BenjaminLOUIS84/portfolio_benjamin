// Détection du scroll pour masquer/afficher le header
let lastScrollTop = 0;

window.addEventListener("scroll", function () {
  let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
  // Cible #wrapper OU .wrapperPortfolio selon la page
  let wrapper = document.getElementById("wrapper") || document.querySelector(".wrapperPortfolio");

  if (wrapper) {
    if (scrollTop > 80 && scrollTop > lastScrollTop) {
      // Défilement vers le bas : on masque le menu
      wrapper.style.top = "-150px";
    } else {
      // Défilement vers le haut ou haut de page : on réaffiche
      wrapper.style.top = "0";
    }
  }
  lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
}, false);

function updateTotal() {
  const basePriceHT = 990;
  const optionPriceHT = 290;
  const tvaRate = 1.20; // 20% TVA

  const checkbox = document.getElementById('opt_multilingue');
  const hasOption = (checkbox && checkbox.checked);

  // Calculs
  const totalHT = hasOption ? (basePriceHT + optionPriceHT) : basePriceHT;
  const totalTTC = Math.round(totalHT * tvaRate);

  // Ciblage du bouton
  const submitBtn = document.getElementById('submit-btn') || document.querySelector('button[type="submit"]');

  if (submitBtn) {
    submitBtn.innerHTML = `Procéder au paiement (${totalHT} € HT / ${totalTTC} € TTC)`;
  }
}

// Sécurité au chargement
document.addEventListener('DOMContentLoaded', updateTotal);


document.querySelectorAll('.container6-track').forEach((track) => {
  const baseHTML = track.innerHTML;
  // Duplique assez de fois pour dépasser largement la largeur PC et mobile
  while (track.scrollWidth < track.parentElement.clientWidth * 2.5) {
    track.insertAdjacentHTML('beforeend', baseHTML);
  }
});


