<?php
// Page medecin : appeler le patient suivant ou un patient choisi.
// Quand on appelle quelqu'un, son statut passe a "en consultation"
// dans data/file-attente.json, donc il sort de la file (ici et sur l'accueil).
include "php/data.php";

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // bouton "Remettre la file a zero" (pratique pour la demo)
    if (isset($_POST["reset"])) {
        copy(__DIR__ . "/data/file-attente-depart.json", $fichier_file);
        header("Location: appeler-patient.php");
        exit;
    }

    if (!isset($_POST["patient"]) || $_POST["patient"] == "") {
        $erreur = "Veuillez d'abord sélectionner un patient.";
    } else {
        $choix = $_POST["patient"];

        // on cherche le patient dans la liste et on change son statut
        $trouve = false;
        for ($i = 0; $i < count($tous_les_patients); $i++) {
            $nom = $tous_les_patients[$i]["prenom"] . " " . $tous_les_patients[$i]["nom"];
            if ($nom == $choix && $tous_les_patients[$i]["statut"] == "en attente") {
                $tous_les_patients[$i]["statut"] = "en consultation";
                $tous_les_patients[$i]["appel"] = date("H:i");
                $trouve = true;
            }
        }

        if ($trouve) {
            // on enregistre la nouvelle liste dans le fichier
            file_put_contents($fichier_file, json_encode($tous_les_patients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            // on recharge la page (sinon F5 renverrait le formulaire)
            header("Location: appeler-patient.php?appele=" . urlencode($choix));
            exit;
        } else {
            $erreur = "Ce patient n'est plus dans la file.";
        }
    }
}

// patient en consultation en ce moment (le dernier appele)
$en_consultation = "";
foreach ($tous_les_patients as $patient) {
    if ($patient["statut"] == "en consultation") {
        $en_consultation = $patient["prenom"] . " " . $patient["nom"] . " (appelé à " . $patient["appel"] . ")";
    }
}

$titre = "Appeler un patient";
$page = "appeler-patient.php";
$role = "medecin";
$css = "appeler.css";
include "php/header.php";
?>
        <h1>Appeler un patient</h1>
        <p class="sous-titre"><?php echo $medecin; ?> · <span class="badge"><?php echo count($file); ?> patient(s) en attente</span></p>

        <?php if (isset($_GET["appele"])) { ?>
            <p class="resultat"><span class="tour">C'est votre tour : <?php echo htmlspecialchars($_GET["appele"]); ?> - en consultation</span></p>
        <?php } elseif ($erreur != "") { ?>
            <p class="erreur"><?php echo $erreur; ?></p>
        <?php } ?>

        <?php if (count($file) == 0) { ?>
            <!-- plus personne dans la file -->
            <div class="carte vide">
                <h2>Plus aucun patient en attente</h2>
                <p class="heure">La salle d'attente est vide.</p>
            </div>
        <?php } else {
            $premier = $file[0]["prenom"] . " " . $file[0]["nom"]; ?>
            <section class="deux-colonnes">
                <form class="carte" method="post" action="appeler-patient.php">
                    <h2>Patient suivant</h2>
                    <!-- initiales : premiere lettre du prenom + premiere lettre du nom -->
                    <div class="initiales"><?php echo mb_substr($file[0]["prenom"], 0, 1) . mb_substr($file[0]["nom"], 0, 1); ?></div>
                    <p class="patient-suivant"><?php echo $premier; ?></p>
                    <p class="heure">Premier dans la file · arrivé(e) à <?php echo $file[0]["arrivee"]; ?></p>
                    <input type="hidden" name="patient" value="<?php echo $premier; ?>">
                    <button type="submit" class="bouton principal">Appeler le suivant</button>
                </form>

                <form class="carte" method="post" action="appeler-patient.php">
                    <h2>Choisir un patient</h2>
                    <p class="heure">Sélectionnez un patient en attente.</p>
                    <ul class="liste-patients">
                        <?php foreach ($file as $p) {
                            $nom = $p["prenom"] . " " . $p["nom"]; ?>
                            <li>
                                <label>
                                    <input type="radio" name="patient" value="<?php echo $nom; ?>">
                                    <span><?php echo $nom; ?></span>
                                    <span class="heure"><?php echo $p["arrivee"]; ?></span>
                                </label>
                            </li>
                        <?php } ?>
                    </ul>
                    <button type="submit" class="bouton">Appeler le patient sélectionné</button>
                </form>
            </section>
        <?php } ?>

        <?php if ($en_consultation != "") { ?>
            <p class="note">En consultation : <?php echo $en_consultation; ?></p>
        <?php } ?>

        <!-- remet les 3 patients de depart (pour refaire la demo) -->
        <form method="post" action="appeler-patient.php" class="reset">
            <button type="submit" name="reset" value="1" class="bouton">Remettre la file à zéro</button>
        </form>
<?php include "php/footer.php"; ?>
