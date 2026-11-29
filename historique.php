<?php
require "php/data.php";

$titre = "Historique de mes passages";
$page  = "historique.php";
include "php/header.php";
?>
    <h1>Historique de mes passages</h1>
    <p class="sous-titre">Vos dernières visites au cabinet.</p>

    <ul class="liste">
      <?php foreach ($historique_patient as $h): ?>
        <li class="carte ligne">
          <div>
            <strong><?= e($h["date"]) ?></strong><br>
            <span class="etiquette"><?= e($h["medecin"]) ?></span>
          </div>
          <span class="badge"><?= e($h["statut"]) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
<?php include "php/footer.php"; ?>
