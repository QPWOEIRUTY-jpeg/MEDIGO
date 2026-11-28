<?php
// Variables attendues : $titre, $page, $role ("patient" ou "medecin")
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $role ?? "patient";

$menus = [
    "patient" => [
        "index.html"         => "Accueil",
        "mes-documents.php"  => "Documents",
        "historique.php"     => "Historique",
        "contact.php"        => "Contact",
    ],
    "medecin" => [
        "salle-attente.php"      => "Salle d'attente",
        "appeler-patient.php"    => "Appeler",
        "documents-patient.php"  => "Documents",
        "historique-medecin.php" => "Historique",
        "chiffres.php"           => "Chiffres",
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medigo – <?= $titre ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <div class="barre">
      <a href="index.html" class="logo">medigo</a>
      <nav aria-label="Menu principal">
        <ul>
          <?php foreach ($menus[$role] as $lien => $nom): ?>
            <li><a href="<?= $lien ?>"<?= $lien === $page ? ' class="actif"' : '' ?>><?= $nom ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </header>
  <main>
