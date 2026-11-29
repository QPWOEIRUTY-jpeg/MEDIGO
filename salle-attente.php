<?php
require "php/data.php";

$titre = "Ma salle d'attente";
$page  = "salle-attente.php";
$role  = "medecin";
$scripts = ["salle-attente.js"];
include "php/header.php";
?>
    <h1>Ma salle d'attente</h1>
    <p class="sous-titre">Dr Camille Martin · Mise à jour : <span id="heure">--:--</span></p>

    <section class="grille">
      <div class="carte">
        <p class="etiquette">En attente</p>
        <p class="chiffre"><?= count($file) ?></p>
      </div>
      <div class="carte">
        <p class="etiquette">En consultation</p>
        <p class="chiffre">1</p>
      </div>
      <div class="carte">
        <p class="etiquette">Terminées aujourd'hui</p>
        <p class="chiffre"><?= $chiffres["terminees"] ?></p>
      </div>
    </section>

    <h2 class="espace">File dans l'ordre d'arrivée</h2>
    <ol class="liste">
      <?php foreach ($file as $i => $p): ?>
        <li class="carte ligne">
          <strong><?= $i + 1 ?> · <?= e($p["prenom"] . " " . $p["nom"]) ?></strong>
          <span class="etiquette">Arrivé(e) à <?= e($p["arrivee"]) ?></span>
        </li>
      <?php endforeach; ?>
    </ol>

    <div class="actions-ligne">
      <a href="appeler-patient.php" class="bouton">Appeler un patient</a>
    </div>
<?php include "php/footer.php"; ?>
