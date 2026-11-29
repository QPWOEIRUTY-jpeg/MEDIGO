<?php
require "php/data.php";

$titre = "Historique des passages";
$page  = "historique-medecin.php";
$role  = "medecin";
$scripts = ["recherche.js"];
include "php/header.php";
?>
    <h1>Historique des passages au cabinet</h1>
    <p class="sous-titre">Dr Camille Martin</p>

    <input type="search" id="recherche" placeholder="Rechercher un patient…" aria-label="Rechercher un patient">

    <ul class="liste espace" id="liste">
      <?php foreach ($historique_medecin as $h): ?>
        <li class="carte ligne">
          <div>
            <strong><?= e($h["patient"]) ?></strong><br>
            <span class="etiquette"><?= e($h["date"]) ?></span>
          </div>
          <span class="badge"><?= e($h["statut"]) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
<?php include "php/footer.php"; ?>
