<?php
require "php/data.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titreDoc = trim($_POST["titre"] ?? "");
    $fichier  = $_FILES["fichier"] ?? null;
    $ext = $fichier ? strtolower(pathinfo($fichier["name"], PATHINFO_EXTENSION)) : "";

    if ($titreDoc === "" || !$fichier || $fichier["error"] !== UPLOAD_ERR_OK) {
        $message = "Veuillez indiquer un titre et choisir un fichier.";
    } elseif (!in_array($ext, ["pdf", "jpg", "jpeg", "png"])) {
        $message = "Format refusé : PDF, JPEG ou PNG uniquement.";
    } else {
        $message = "Document « " . e($titreDoc) . " » envoyé à " . e($_POST["patient"]) . ".";
    }
}

$titre = "Documents patient";
$page  = "documents-patient.php";
$role  = "medecin";
include "php/header.php";
?>
    <h1>Documents patient</h1>
    <p class="sous-titre">Camille Dupont · en consultation</p>

    <?php if ($message): ?><p class="carte message visible"><?= $message ?></p><?php endif; ?>

    <section class="deux-colonnes">
      <div class="carte">
        <h2>Documents fournis</h2>
        <ul class="liste">
          <?php foreach ($documents as $d): ?>
            <li class="ligne">
              <span><?= e($d["titre"]) ?> <span class="etiquette">· <?= e($d["date"]) ?></span></span>
              <a href="#">Ouvrir</a>
            </li>
          <?php endforeach; ?>
        </ul>
        <form method="post" action="salle-attente.php">
          <button type="submit" class="bouton secondaire">Terminer la consultation</button>
        </form>
      </div>

      <form class="carte" method="post" action="documents-patient.php" enctype="multipart/form-data">
        <h2>Envoyer un document</h2>
        <label class="champ">Patient destinataire
          <input type="text" name="patient" value="Camille Dupont" readonly>
        </label>
        <label class="champ">Titre du document
          <input type="text" name="titre" placeholder="Ex. Ordonnance" required>
        </label>
        <label class="champ">Fichier (PDF, JPEG ou PNG)
          <input type="file" name="fichier" accept=".pdf,.jpg,.jpeg,.png" required>
        </label>
        <button type="submit" class="bouton">Déposer le document</button>
        <p class="etiquette">Envoi réservé aux patients avec compte.</p>
      </form>
    </section>
<?php include "php/footer.php"; ?>
