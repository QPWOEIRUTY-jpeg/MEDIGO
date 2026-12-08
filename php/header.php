<?php
// Haut de page commun a toutes les pages.
// Avant de faire include, chaque page definit :
//   $titre -> le titre de l'onglet
//   $page  -> le nom du fichier, pour souligner le bon lien du menu
//   $role  -> "medecin" pour le menu medecin (sinon menu patient)

if (!isset($role)) {
    $role = "patient";
}

// liens du menu : nom du fichier => texte affiche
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
    <!-- polices Poppins (titres) et Inter (texte) depuis Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="barre">
            <a href="index.php" class="logo">medigo</a>
            <nav>
                <ul>
                    <?php
                    // on affiche chaque lien du menu
                    // si c'est la page actuelle, on ajoute la classe "actif" (lien souligne)
                    foreach ($menu as $lien => $nom) {
                        if ($lien == $page) {
                            echo '<li><a href="' . $lien . '" class="actif">' . $nom . '</a></li>';
                        } else {
                            echo '<li><a href="' . $lien . '">' . $nom . '</a></li>';
                        }
                    }
                    ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
