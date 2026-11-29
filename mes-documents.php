<?php
session_start();
require "php/data.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fichier = $_FILES["fichier"] ?? null;
    $ext = $fichier ? strtolower(pathinfo($fichier["name"], PATHINFO_EXTENSION)) : "";

    if (!$fichier || $fichier["error"] !== UPLOAD_ERR_OK) {
        $message = "Aucun fichier reçu.";
    } elseif (!in_array($ext, ["pdf", "jpg", "jpeg", "png"])) {
        $message = "Format refusé : PDF, JPEG ou PNG uniquement.";
    } else {
        $message = "Document « " . e($fichier["name"]) . " » ajouté.";
    }
}

$titre = "Mes documents";
$page  = "mes-documents.php";
$scripts = ["recherche.js"];
include "php/header.php";
?>
    <h1>Mes documents</h1>
    <p class="sous-titre">Consulter, rechercher, télécharger et ajouter des documents.</p>

    <?php if ($message): ?><p class="carte message visible"><?= $message ?></p><?php endif; ?>

    <form method="post" action="mes-documents.php" enctype="multipart/form-data" class="actions-ligne">
      <input type="file" name="fichier" accept=".pdf,.jpg,.jpeg,.png" required>
      <button type="submit" class="bouton">Déposer un document</button>
    </form>

    <input type="search" id="recherche" placeholder="Rechercher un document…" aria-label="Rechercher un document">

    <ul class="liste espace" id="liste">
      <?php foreach ($documents as $d): ?>
        <li class="carte ligne">
          <div>
            <strong><?= e($d["titre"]) ?></strong><br>
            <span class="etiquette"><?= e($d["medecin"]) ?> · <?= e($d["date"]) ?> · <?= e($d["type"]) ?></span>
          </div>
          <a href="#" class="bouton secondaire">Télécharger</a>
        </li>
      <?php endforeach; ?>
    </ul>
<?php include "php/footer.php"; ?>
