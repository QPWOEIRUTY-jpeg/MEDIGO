<?php
session_start();

function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$vals = ['nom' => '', 'email' => '', 'objet' => '', 'message' => ''];
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($vals as $cle => $_) {
        $vals[$cle] = trim($_POST[$cle] ?? '');
    }

    if ($vals['nom'] === '')     $erreurs['nom'] = "Indiquez votre nom.";
    if (!filter_var($vals['email'], FILTER_VALIDATE_EMAIL))
        $erreurs['email'] = "Indiquez une adresse e-mail valide.";
    if ($vals['objet'] === '')   $erreurs['objet'] = "Indiquez l'objet de votre message.";
    if ($vals['message'] === '') $erreurs['message'] = "Écrivez votre message.";

    if (!$erreurs) {
        // On enregistre le message dans data/messages.txt (dossier protégé)
        $dossier = __DIR__ . '/data';
        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
            file_put_contents($dossier . '/.htaccess', "Require all denied\n");
        }
        $ligne = date('c') . ' | ' . $vals['nom'] . ' | ' . $vals['email'] . ' | '
               . $vals['objet'] . ' | ' . str_replace(["\r", "\n"], ' ', $vals['message']) . PHP_EOL;
        file_put_contents($dossier . '/messages.txt', $ligne, FILE_APPEND | LOCK_EX);

        header("Location: contact.php?ok=1"); // évite le renvoi du formulaire au F5
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Medigo</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>
    <div class="logo">medigo</div>
    <div>
        <a href="index.html">Accueil</a>
        <a href="documents.html">Documents</a>
        <a href="historique.php">Historique</a>
        <a href="contact.php" class="actif" aria-current="page">Contact</a>
    </div>
    <a href="profil.php">Paramètres</a>
</nav>

<div class="container">

    <h1>Contacter l’équipe Medigo</h1>

    <?php if (isset($_GET['ok'])): ?>
        <p class="succes">Message envoyé. L’équipe Medigo vous répond bientôt.</p>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="formulaire">

            <div>
                <label for="nom">NOM</label>
                <input type="text" id="nom" name="nom" placeholder="Nom" value="<?= e($vals['nom']) ?>" required>
                <small class="erreur"><?= e($erreurs['nom'] ?? '') ?></small>
            </div>

            <div>
                <label for="email">E-MAIL</label>
                <input type="email" id="email" name="email" placeholder="Adresse e-mail" value="<?= e($vals['email']) ?>" required>
                <small class="erreur"><?= e($erreurs['email'] ?? '') ?></small>
            </div>

            <div>
                <label for="objet">OBJET</label>
                <input type="text" id="objet" name="objet" placeholder="Objet" value="<?= e($vals['objet']) ?>" required>
                <small class="erreur"><?= e($erreurs['objet'] ?? '') ?></small>
            </div>

            <div>
                <label for="message">VOTRE MESSAGE</label>
                <textarea id="message" name="message" rows="4" placeholder="Message" required><?= e($vals['message']) ?></textarea>
                <small class="erreur"><?= e($erreurs['message'] ?? '') ?></small>
            </div>

        </div>

        <button type="submit">ENVOYER MON MESSAGE ↗</button>
    </form>

</div>

<footer>
    <a href="faq.html">FAQ</a> ·
    <a href="cgu.html">Conditions générales d'utilisation</a> ·
    <a href="mentions.html">Mentions légales</a>
</footer>

</body>
</html>
