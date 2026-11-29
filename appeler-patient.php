<?php
require "php/data.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $choix = $_POST["patient"] ?? "";
    if ($choix === "") {
        $message = "Veuillez d'abord sélectionner un patient.";
    } else {
        $message = e($choix) . " est appelé(e) – statut : en consultation.";
    }
}

$premier = $file[0];

$titre = "Appeler un patient";
$page  = "appeler-patient.php";
$role  = "medecin";
$scripts = ["appeler.js"];
include "php/header.php";
?>
    <h1>Appeler un patient</h1>
    <p class="sous-titre">Dr Camille Martin · <span class="badge"><?= count($file) ?> patients en attente</span></p>

    <section class="deux-colonnes">
      <form class="carte" method="post" action="appeler-patient.php">
        <h2>Patient suivant</h2>
        <p class="patient-suivant"><?= e($premier["prenom"] . " " . $premier["nom"]) ?></p>
        <p class="heure">Premier dans la file · arrivé(e) à <?= e($premier["arrivee"]) ?></p>
        <input type="hidden" name="patient" value="<?= e($premier["prenom"] . " " . $premier["nom"]) ?>">
        <button type="submit" class="bouton">Appeler le suivant</button>
      </form>

      <form class="carte" method="post" action="appeler-patient.php" id="form-choix">
        <h2>Choisir un patient</h2>
        <p class="heure">Sélectionnez un patient en attente.</p>
        <ul class="liste-patients">
          <?php foreach ($file as $p): $nom = $p["prenom"] . " " . $p["nom"]; ?>
            <li><label><input type="radio" name="patient" value="<?= e($nom) ?>"> <span><?= e($nom) ?></span> <span class="heure"><?= e($p["arrivee"]) ?></span></label></li>
          <?php endforeach; ?>
        </ul>
        <button type="submit" class="bouton secondaire">Appeler le patient sélectionné</button>
      </form>
    </section>

    <div class="carte message<?= $message ? " visible" : "" ?>" id="message" role="status"><?= $message ?></div>

    <p class="note">Le patient appelé passe au statut « en consultation ».</p>
<?php include "php/footer.php"; ?>
