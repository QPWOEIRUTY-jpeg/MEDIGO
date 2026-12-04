<?php
session_start();
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom    = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $mdp    = $_POST["mdp"] ?? "";
    $mdp2   = $_POST["mdp2"] ?? "";

    if ($nom === "" || $prenom === "" || $email === "" || $mdp === "") {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse e-mail invalide.";
    } elseif (strlen($mdp) < 8) {
        $erreur = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($mdp !== $mdp2) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } else {
        $_SESSION["prenom"] = $prenom;
        $_SESSION["compte"] = true;
        header("Location: choisir-medecin.php");
        exit;
    }
}

$titre = "Créer un compte";
$page  = "";
$scripts = ["tablette.js"];
include "php/header.php";
?>
    <h1>Créer un compte</h1>
    <p class="sous-titre">Avec un compte, vous recevez et ajoutez vos documents.</p>

    <form class="carte" method="post" action="inscription.php">
      <?php if ($erreur): ?><p class="erreur"><?= $erreur ?></p><?php endif; ?>
      <label class="champ">Nom
        <input type="text" name="nom" value="<?= htmlspecialchars($_POST["nom"] ?? "") ?>" required>
      </label>
      <label class="champ">Prénom
        <input type="text" name="prenom" value="<?= htmlspecialchars($_POST["prenom"] ?? "") ?>" required>
      </label>
      <label class="champ">Adresse e-mail
        <input type="email" name="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" required>
      </label>
      <label class="champ">Mot de passe (8 caractères minimum)
        <input type="password" name="mdp" minlength="8" required>
      </label>
      <label class="champ">Confirmer le mot de passe
        <input type="password" name="mdp2" minlength="8" required>
      </label>
      <button type="submit" class="bouton">Créer mon compte</button>
    </form>
<?php include "php/footer.php"; ?>
