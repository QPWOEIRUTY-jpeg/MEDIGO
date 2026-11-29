// Affiche l'heure de mise à jour et recharge la salle d'attente toutes les 30 s
const heure = document.getElementById("heure");
const maintenant = new Date();
heure.textContent = maintenant.toLocaleTimeString("fr-FR", { hour: "2-digit", minute: "2-digit" });

setTimeout(function () {
  window.location.reload();
}, 30000);
