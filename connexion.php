<?php
session_start();
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $mdp   = $_POST["mdp"] ?? "";

    if ($email === "" || $mdp === "") {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        // Connexion fictive : pas encore de base de données
        $_SESSION["prenom"] = ucfirst(explode("@", $email)[0]);
        $_SESSION["compte"] = true;
        header("Location: choisir-medecin.php");
        exit;
    }
}

$titre = "S'identifier";
$page  = "";
$scripts = ["tablette.js"];
include "php/header.php";
?>
    <h1>S'identifier</h1>
    <p class="sous-titre">Connectez-vous pour signaler votre arrivée et retrouver vos documents.</p>

    <form class="carte" method="post" action="connexion.php">
      <?php if ($erreur): ?><p class="erreur"><?= $erreur ?></p><?php endif; ?>
      <label class="champ">Adresse e-mail
        <input type="email" name="email" required>
      </label>
      <label class="champ">Mot de passe
        <input type="password" name="mdp" required>
      </label>
      <button type="submit" class="bouton">Se connecter</button>
      <a href="#">Mot de passe oublié ?</a>
    </form>

    <p class="note">Pas encore de compte ? <a href="inscription.php">Créer un compte</a> ou <a href="invite.php">continuer sans compte</a>.</p>
<?php include "php/footer.php"; ?>
