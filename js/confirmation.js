// Retour automatique à l'accueil 20 secondes après la confirmation
let secondes = 20;
const compteur = document.getElementById("compteur");

setInterval(function () {
  secondes--;
  compteur.textContent = secondes;
  if (secondes <= 0) {
    window.location.href = "index.html";
  }
}, 1000);
