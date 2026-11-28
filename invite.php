<?php
session_start();
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom    = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");

    if ($nom === "" || $prenom === "") {
        $erreur = "Votre nom et votre prénom sont nécessaires.";
    } else {
        $_SESSION["prenom"] = $prenom;
        $_SESSION["compte"] = false;
        header("Location: choisir-medecin.php");
        exit;
    }
}

$titre = "Continuer en tant qu'invité";
$page  = "";
$scripts = ["tablette.js"];
include "php/header.php";
?>
    <h1>Continuer en tant qu'invité</h1>
    <p class="sous-titre">Signaler mon arrivée uniquement. Sans compte, les documents sont remis en main propre.</p>

    <form class="carte" method="post" action="invite.php">
      <?php if ($erreur): ?><p class="erreur"><?= $erreur ?></p><?php endif; ?>
      <label class="champ">Nom
        <input type="text" name="nom" placeholder="Votre nom" required>
      </label>
      <label class="champ">Prénom
        <input type="text" name="prenom" placeholder="Votre prénom" required>
      </label>
      <button type="submit" class="bouton">Continuer · Choisir mon médecin</button>
    </form>
<?php include "php/footer.php"; ?>
