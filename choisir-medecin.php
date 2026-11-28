<?php
session_start();
require "php/data.php";

if (!isset($_SESSION["prenom"])) {
    header("Location: index.html");
    exit;
}

$titre = "Choisir mon médecin";
$page  = "";
$scripts = ["tablette.js"];
include "php/header.php";
?>
    <h1>Choisir mon médecin</h1>
    <p class="sous-titre">Bonjour <?= e($_SESSION["prenom"]) ?>. Chaque médecin possède sa propre file d'attente.</p>

    <form method="post" action="confirmation.php">
      <div class="grille">
        <?php foreach ($medecins as $id => $m): ?>
          <div class="medecin">
            <input type="radio" name="medecin" id="m<?= $id ?>" value="<?= $id ?>" required>
            <label for="m<?= $id ?>">
              <div class="carte">
                <h2><?= e($m["nom"]) ?></h2>
                <p class="etiquette"><?= e($m["specialite"]) ?></p>
              </div>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="actions-ligne">
        <button type="submit" class="bouton">Confirmer mon arrivée</button>
      </div>
    </form>
<?php include "php/footer.php"; ?>
