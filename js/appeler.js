// Vérifie qu'un patient est sélectionné avant d'envoyer le formulaire
const formChoix = document.getElementById("form-choix");
const message = document.getElementById("message");

formChoix.addEventListener("submit", function (event) {
  if (!formChoix.querySelector('input[name="patient"]:checked')) {
    event.preventDefault();
    message.textContent = "Veuillez d'abord sélectionner un patient.";
    message.classList.add("visible");
  }
});
