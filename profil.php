<?php
session_start();

if (!isset($_SESSION['profil'])) {
    $_SESSION['profil'] = [
        'nom' => 'Dupont',
        'prenom' => 'Camille',
        'email' => 'camille@exemple.fr',
        'telephone' => ''
    ];
}

function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom       = trim($_POST['nom'] ?? '');
    $prenom    = trim($_POST['prenom'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    if ($nom === '')    $erreurs['nom'] = "Indiquez votre nom.";
    if ($prenom === '') $erreurs['prenom'] = "Indiquez votre prénom.";
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))
        $erreurs['email'] = "Adresse e-mail invalide.";
    if ($telephone !== '' && !preg_match('/^[0-9 +().-]{8,20}$/', $telephone))
        $erreurs['telephone'] = "Numéro de téléphone invalide.";

    if (!$erreurs) {
        $_SESSION['profil'] = compact('nom', 'prenom', 'email', 'telephone');
        header("Location: profil.php?ok=1"); // évite le renvoi du formulaire au F5
        exit;
    }
    $p = compact('nom', 'prenom', 'email', 'telephone'); // garde ce que l'utilisateur a tapé
} else {
    $p = $_SESSION['profil'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Medigo</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>
    <div class="logo">medigo</div>
    <div>
        <a href="index.html">Accueil</a>
        <a href="documents.html">Documents</a>
        <a href="historique.php">Historique</a>
        <a href="contact.php">Contact</a>
    </div>
    <a href="profil.php">Paramètres</a>
</nav>

<div class="container">

    <h1>Mon profil</h1>
    <p>Modifier mes informations personnelles</p>

    <?php if (isset($_GET['ok'])): ?>
        <p class="succes">Vos informations sont enregistrées.</p>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="formulaire">

            <div>
                <label for="nom">NOM</label>
                <input type="text" id="nom" name="nom" value="<?= e($p['nom']) ?>" required>
                <small class="erreur"><?= e($erreurs['nom'] ?? '') ?></small>
            </div>

            <div>
                <label for="prenom">PRÉNOM</label>
                <input type="text" id="prenom" name="prenom" value="<?= e($p['prenom']) ?>" required>
                <small class="erreur"><?= e($erreurs['prenom'] ?? '') ?></small>
            </div>

            <div>
                <label for="email">E-MAIL</label>
                <input type="email" id="email" name="email" value="<?= e($p['email']) ?>">
                <small class="erreur"><?= e($erreurs['email'] ?? '') ?></small>
            </div>

            <div>
                <label for="telephone">TÉLÉPHONE</label>
                <input type="tel" id="telephone" name="telephone" value="<?= e($p['telephone']) ?>">
                <small class="erreur"><?= e($erreurs['telephone'] ?? '') ?></small>
            </div>

        </div>

        <button type="submit">ENREGISTRER LES MODIFICATIONS ↗</button>
    </form>

</div>

<footer>
    <a href="faq.html">FAQ</a> ·
    <a href="cgu.html">Conditions générales d'utilisation</a> ·
    <a href="mentions.html">Mentions légales</a>
</footer>

</body>
</html>
