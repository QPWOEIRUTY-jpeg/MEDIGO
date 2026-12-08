<?php
require "php/data.php";
$titre = "Questions fréquentes";
$page  = "faq.php";
include "php/header.php";
?>
    <h1>Questions fréquentes</h1>
    <p class="sous-titre">Tout ce qu'il faut savoir pour utiliser Medigo au cabinet.</p>

    <section class="faq">
      <?php foreach ($faq as $question => $reponse): ?>
        <details>
          <summary><?= e($question) ?></summary>
          <p><?= e($reponse) ?></p>
        </details>
      <?php endforeach; ?>
    </section>

    <p class="note">Vous ne trouvez pas votre réponse ? <a href="contact.php">Contactez-nous</a>.</p>
<?php include "php/footer.php"; ?>
