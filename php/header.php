<?php
// Variables attendues : $titre, $page, $role ("patient" ou "medecin")
$role = $role ?? "patient";
$menus = [
    "patient" => ["index.php" => "Accueil", "faq.php" => "FAQ", "contact.php" => "Contact"],
    "medecin" => ["salle-attente.php" => "Salle d'attente", "appeler-patient.php" => "Appeler",
                  "documents-patient.php" => "Documents", "historique-medecin.php" => "Historique", "chiffres.php" => "Chiffres"],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medigo – <?= $titre ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <div class="barre">
      <a href="index.php" class="logo">medigo</a>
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
