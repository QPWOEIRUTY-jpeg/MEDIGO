<?php
// Page d'accueil de la tablette
include "php/data.php";     // donnees ($file)

$titre = "Accueil";
$page = "index.php";
$css = "accueil.css";
include "php/header.php";   // haut de page + menu
?>
        <section class="accueil">
            <!-- colonne de gauche : titre et boutons -->
            <div>
                <h1>Votre arrivée au cabinet,<br>en toute simplicité</h1>
                <p class="sous-titre">Signalez votre présence en quelques secondes, puis installez-vous en salle d'attente.</p>
                <div class="actions">
                    <a href="connexion.php" class="bouton">S'identifier</a>
                    <a href="inscription.php" class="bouton secondaire">Créer un compte</a>
                    <a href="invite.php" class="bouton secondaire">Continuer sans compte</a>
                </div>
            </div>

            <!-- colonne de droite : file d'attente, on affiche seulement les prenoms -->
            <aside class="carte file">
                <h2>File d'attente</h2>
                <ol>
                    <?php
                    // une ligne <li> pour chaque patient de $file
                    // htmlspecialchars evite qu'un nom casse le HTML
                    foreach ($file as $patient) {
                        echo "<li>" . htmlspecialchars($patient["prenom"]) . "</li>";
                    }
                    ?>
                </ol>
            </aside>
        </section>

        <p class="note">Pour protéger vos informations, seuls les prénoms s'affichent. La tablette vous déconnecte après 1 minute sans activité.</p>
<?php include "php/footer.php"; // bas de page ?>
