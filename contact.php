<?php
$erreur = "";
$envoye = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom     = trim($_POST["nom"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $contenu = trim($_POST["message"] ?? "");

    if ($nom === "" || $email === "" || $contenu === "") {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse e-mail invalide.";
    } else {
        $envoye = true; // l'envoi réel (mail()) sera ajouté plus tard
    }
}

$titre = "Contact";
$page  = "contact.php";
include "php/header.php";
?>
    <h1>Contact</h1>
    <p class="sous-titre">Une question sur Medigo ? Écrivez-nous.</p>

    <?php if ($envoye): ?>
      <p class="carte message visible">Merci <?= htmlspecialchars($nom) ?>, votre message a bien été envoyé.</p>
    <?php else: ?>
      <form class="carte" method="post" action="contact.php">
        <?php if ($erreur): ?><p class="erreur"><?= $erreur ?></p><?php endif; ?>
        <label class="champ">Nom
          <input type="text" name="nom" value="<?= htmlspecialchars($_POST["nom"] ?? "") ?>" required>
        </label>
        <label class="champ">Adresse e-mail
          <input type="email" name="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" required>
        </label>
        <label class="champ">Message
          <textarea name="message" required><?= htmlspecialchars($_POST["message"] ?? "") ?></textarea>
        </label>
        <button type="submit" class="bouton">Envoyer</button>
      </form>
    <?php endif; ?>
<?php include "php/footer.php"; ?>
