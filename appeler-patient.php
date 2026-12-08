<?php
require "php/data.php";

$appele = "";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $choix = trim($_POST["patient"] ?? "");
    if ($choix === "") {
        $erreur = "Veuillez d'abord sélectionner un patient.";
    } else {
        $appele = $choix;
    }
}

$premier = $file[0]["prenom"] . " " . $file[0]["nom"];

$titre = "Appeler un patient";
$page  = "appeler-patient.php";
$role  = "medecin";
include "php/header.php";
?>
    <h1>Appeler un patient</h1>
    <p class="sous-titre"><?= e($medecin) ?> · <span class="badge"><?= count($file) ?> patients en attente</span></p>

    <section class="deux-colonnes">
      <form class="carte" method="post" action="appeler-patient.php">
        <h2>Patient suivant</h2>
        <p class="patient-suivant"><?= e($premier) ?></p>
        <p class="heure">Premier dans la file · arrivé(e) à <?= e($file[0]["arrivee"]) ?></p>
        <input type="hidden" name="patient" value="<?= e($premier) ?>">
        <button type="submit" class="bouton">Appeler le suivant</button>
      </form>

      <form class="carte" method="post" action="appeler-patient.php">
        <h2>Choisir un patient</h2>
        <p class="heure">Sélectionnez un patient en attente.</p>
        <ul class="liste-patients">
          <?php foreach ($file as $p): $nom = $p["prenom"] . " " . $p["nom"]; ?>
            <li>
              <label>
                <input type="radio" name="patient" value="<?= e($nom) ?>">
                <span><?= e($nom) ?></span>
                <span class="heure"><?= e($p["arrivee"]) ?></span>
              </label>
            </li>
          <?php endforeach; ?>
        </ul>
        <button type="submit" class="bouton secondaire">Appeler le patient sélectionné</button>
      </form>
    </section>

    <?php if ($appele): ?>
      <p class="resultat"><span class="tour">C'est votre tour : <?= e($appele) ?> – en consultation</span></p>
    <?php elseif ($erreur): ?>
      <p class="erreur"><?= $erreur ?></p>
    <?php endif; ?>

    <p class="note">Le patient appelé passe au statut « en consultation ».</p>
<?php include "php/footer.php"; ?>
