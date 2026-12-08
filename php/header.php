<?php
if (!isset($role)) {
    $role = "patient";
}

if ($role == "medecin") {
    $menu = array(
        "salle-attente.php" => "Salle d'attente",
        "appeler-patient.php" => "Appeler",
        "documents-patient.php" => "Documents",
        "historique-medecin.php" => "Historique",
        "chiffres.php" => "Chiffres"
    );
} else {
    $menu = array(
        "index.php" => "Accueil",
        "faq.php" => "FAQ",
        "contact.php" => "Contact"
    );
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medigo - <?php echo $titre; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="barre">
            <a href="index.php" class="logo">medigo</a>
            <nav>
                <ul>
                    <?php foreach ($menu as $lien => $nom) { ?>
                        <li><a href="<?php echo $lien; ?>" <?php if ($lien == $page) { echo 'class="actif"'; } ?>><?php echo $nom; ?></a></li>
                    <?php } ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
