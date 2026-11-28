// Déconnexion automatique de la tablette après 1 minute sans activité
let minuteur;

function relancerMinuteur() {
  clearTimeout(minuteur);
  minuteur = setTimeout(function () {
    window.location.href = "index.html";
  }, 60000);
}

["click", "keydown", "touchstart", "mousemove"].forEach(function (evt) {
  document.addEventListener(evt, relancerMinuteur);
});
relancerMinuteur();
