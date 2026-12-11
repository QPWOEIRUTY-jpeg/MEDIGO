<?php
// Haut de page commun a toutes les pages.
// Avant de faire include, chaque page definit :
//   $titre -> le titre de l'onglet (et le nom de la page dans le footer)
//   $page  -> le nom du fichier, pour marquer le bon lien du menu
//   $role  -> "medecin" pour le menu medecin (sinon menu patient)
//   $css   -> (optionnel) le fichier CSS propre a la page, ex : "accueil.css"

if (!isset($role)) {
    $role = "patient";
}

// liens du milieu : nom du fichier => texte affiche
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
    <?php if (isset($css)) { ?>
        <link rel="stylesheet" href="css/<?php echo $css; ?>">
    <?php } ?>
</head>
<body>
    <header>
        <div class="barre">
            <a href="index.php" class="logo"><img src="images/logo-medigo.svg" alt="Medigo"></a>

            <ul class="menu-centre">
                <?php
                // si c'est la page actuelle, on ajoute la classe "actif" (texte en gras)
                foreach ($menu as $lien => $nom) {
                    if ($lien == $page) {
                        echo '<li><a href="' . $lien . '" class="actif">' . $nom . '</a></li>';
                    } else {
                        echo '<li><a href="' . $lien . '">' . $nom . '</a></li>';
                    }
                }
                ?>
            </ul>

            <!-- lien de droite : souligne quand on est sur la page -->
            <a href="parametres.php" class="lien-droite<?php if ($page == "parametres.php") { echo " actif"; } ?>">Paramètres</a>
        </div>
    </header>
    <main>
