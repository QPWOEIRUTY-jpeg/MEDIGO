<?php
// Données fictives en attendant la base de données
$medecin = "Dr Camille Martin";

$file = [
    ["prenom" => "Alex", "nom" => "Moreau", "arrivee" => "10:10"],
    ["prenom" => "Léa",  "nom" => "Robert", "arrivee" => "10:15"],
    ["prenom" => "Sam",  "nom" => "Petit",  "arrivee" => "10:21"],
];

$faq = [
    "À quoi sert Medigo ?" => "Medigo vous permet de signaler votre arrivée au cabinet sur la tablette de l'entrée. Vous êtes directement ajouté à la file d'attente de votre médecin, sans passer au comptoir.",
    "Dois-je obligatoirement créer un compte ?" => "Non. Votre nom et votre prénom suffisent pour signaler votre arrivée. Un compte vous permet en plus de recevoir et d'ajouter vos documents et de consulter l'historique de vos passages.",
    "Comment est calculé le temps d'attente ?" => "L'attente estimée correspond au nombre de personnes avant vous, multiplié par la durée moyenne des consultations de votre médecin ce jour-là.",
    "Comment saurai-je que c'est mon tour ?" => "Votre médecin suit sa salle d'attente en direct et vous appelle lorsque c'est votre tour. Votre statut passe alors de « en attente » à « en consultation ».",
    "Mes informations sont-elles protégées ?" => "Oui. Seul votre prénom s'affiche sur la tablette et chaque médecin ne voit que sa propre file. La tablette vous déconnecte automatiquement après 1 minute sans activité.",
    "Je n'ai pas de compte : comment récupérer mes documents ?" => "Sans compte, les documents vous sont remis en main propre par votre médecin.",
    "Puis-je prendre rendez-vous avec Medigo ?" => "Non. Medigo gère uniquement votre arrivée au cabinet et la file d'attente. La prise de rendez-vous se fait directement auprès de votre cabinet.",
    "J'ai oublié mon mot de passe, que faire ?" => "Sur la page de connexion, cliquez sur « Mot de passe oublié » et suivez les instructions reçues par e-mail.",
];

function e($texte) {
    return htmlspecialchars($texte, ENT_QUOTES, "UTF-8");
}
