<?php
include "php/data.php";
$titre = "Accueil";
$page = "index.php";
include "php/header.php";
?>
        <section class="accueil">
            <div>
                <h1>Votre arrivée au cabinet,<br>en toute simplicité</h1>
                <p class="sous-titre">Signalez votre présence en quelques secondes, puis installez-vous en salle d'attente.</p>
                <div class="actions">
                    <a href="connexion.php" class="bouton">S'identifier</a>
                    <a href="inscription.php" class="bouton secondaire">Créer un compte</a>
                    <a href="invite.php" class="bouton secondaire">Continuer sans compte</a>
                </div>
            </div>

            <!-- file d'attente : on affiche que les prenoms -->
            <aside class="carte file">
                <h2>File d'attente</h2>
                <ol>
                    <?php foreach ($file as $patient) { ?>
                        <li><?php echo htmlspecialchars($patient["prenom"]); ?></li>
                    <?php } ?>
                </ol>
            </aside>
        </section>

        <p class="note">Pour protéger vos informations, seuls les prénoms s'affichent. La tablette vous déconnecte après 1 minute sans activité.</p>
<?php include "php/footer.php"; ?>
