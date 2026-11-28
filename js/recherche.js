// Filtre la liste en direct pendant la saisie
const recherche = document.getElementById("recherche");
const elements = document.querySelectorAll("#liste li");

recherche.addEventListener("input", function () {
  const texte = recherche.value.toLowerCase();
  elements.forEach(function (li) {
    li.style.display = li.textContent.toLowerCase().includes(texte) ? "" : "none";
  });
});
