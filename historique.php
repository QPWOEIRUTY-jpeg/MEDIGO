<?php
session_start();

function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

// Données de démonstration (plus tard : requête MySQL)
$passages = [
    ['date' => '20/10/2026', 'medecin' => 'Dr Camille Martin', 'statut' => 'Terminée'],
    ['date' => '12/09/2026', 'medecin' => 'Dr Sarah Bernard',  'statut' => 'Terminée'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique - Medigo</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>
    <div class="logo">medigo</div>
    <div>
        <a href="index.html">Accueil</a>
        <a href="documents.html">Documents</a>
        <a href="historique.php" class="actif" aria-current="page">Historique</a>
        <a href="contact.php">Contact</a>
    </div>
    <a href="profil.php">Paramètres</a>
</nav>

<div class="container">

    <h1>Historique de mes passages</h1>

    <?php if (empty($passages)): ?>
        <p class="vide">Aucun passage pour le moment. Vos consultations apparaîtront ici.</p>
    <?php else: ?>
        <ul class="liste">
            <?php foreach ($passages as $p): ?>
                <li class="carte">
                    <strong><?= e($p['date']) ?></strong>
                    <span><?= e($p['medecin']) ?> · <?= e($p['statut']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</div>

<footer>
    <a href="faq.html">FAQ</a> ·
    <a href="cgu.html">Conditions générales d'utilisation</a> ·
    <a href="mentions.html">Mentions légales</a>
</footer>

</body>
</html>
