<?php
session_start();
require "php/data.php";

$id = (int) ($_POST["medecin"] ?? 0);
if (!isset($_SESSION["prenom"]) || !isset($medecins[$id])) {
    header("Location: choisir-medecin.php");
    exit;
}

$medecin  = $medecins[$id];
$avant    = count($file);                 // personnes déjà en attente
$position = $avant + 1;
$attente  = $avant * $medecin["duree"];   // personnes avant soi × durée moyenne

$titre = "Présence confirmée";
$page  = "";
$scripts = ["tablette.js", "confirmation.js"];
include "php/header.php";
?>
    <h1>Votre présence est confirmée</h1>
    <p class="sous-titre">Merci, <?= e($_SESSION["prenom"]) ?>. Vous êtes inscrit(e) dans la file de <?= e($medecin["nom"]) ?>.</p>

    <section class="grille">
      <div class="carte">
        <p class="etiquette">Votre position</p>
        <p class="chiffre"><?= $position ?>e</p>
      </div>
      <div class="carte">
        <p class="etiquette">Attente estimée</p>
        <p class="chiffre"><?= $attente ?> min</p>
      </div>
      <div class="carte">
        <p class="etiquette">Salle où patienter</p>
        <p class="chiffre"><?= e($medecin["salle"]) ?></p>
      </div>
    </section>

    <p class="note">Retour à l'accueil dans <strong id="compteur">20</strong> secondes. Seuls les prénoms sont affichés.</p>
<?php
// L'arrivée est enregistrée : on libère la tablette pour le patient suivant
session_destroy();
include "php/footer.php";
?>
