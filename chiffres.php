<?php
require "php/data.php";

$titre = "Chiffres de la journée";
$page  = "chiffres.php";
$role  = "medecin";
include "php/header.php";
?>
    <h1>Chiffres de la journée</h1>
    <p class="sous-titre">Dr Camille Martin · <?= date("d/m/Y") ?></p>

    <section class="grille">
      <div class="carte">
        <p class="etiquette">Patients arrivés</p>
        <p class="chiffre"><?= $chiffres["arrives"] ?></p>
      </div>
      <div class="carte">
        <p class="etiquette">Attente moyenne</p>
        <p class="chiffre"><?= $chiffres["attente"] ?> min</p>
      </div>
      <div class="carte">
        <p class="etiquette">Consultations terminées</p>
        <p class="chiffre"><?= $chiffres["terminees"] ?></p>
      </div>
    </section>

    <p class="note">Attente estimée = personnes avant soi × durée moyenne des consultations du jour.</p>
<?php include "php/footer.php"; ?>
