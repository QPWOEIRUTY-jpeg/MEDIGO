<?php
// Page FAQ : les questions viennent du tableau $faq dans php/data.php
include "php/data.php";

$titre = "Questions fréquentes";
$page = "faq.php";
$css = "faq.css";
include "php/header.php";
?>
        <h1>Questions fréquentes</h1>
        <p class="sous-titre">Tout ce qu'il faut savoir pour utiliser Medigo au cabinet.</p>

        <section class="faq">
            <?php
            // pour chaque question on cree un bloc <details>
            // <summary> = la question (on clique dessus), <p> = la reponse qui s'ouvre
            foreach ($faq as $question => $reponse) {
                echo "<details>";
                echo "<summary>" . htmlspecialchars($question) . "</summary>";
                echo "<p>" . htmlspecialchars($reponse) . "</p>";
                echo "</details>";
            }
            ?>
        </section>

        <p class="note">Vous ne trouvez pas votre réponse ? <a href="contact.php">Contactez-nous</a>.</p>
<?php include "php/footer.php"; ?>
