<?php
// Donnees de test, en attendant la base de donnees.
// Ce fichier est inclus dans les pages avec include "php/data.php";

$medecin = "Dr Camille Martin";

// file d'attente : un tableau de patients
// chaque patient est lui-meme un tableau (prenom, nom, heure d'arrivee)
$file = array(
    array("prenom" => "Alex", "nom" => "Moreau", "arrivee" => "10:10"),
    array("prenom" => "Léa", "nom" => "Robert", "arrivee" => "10:15"),
    array("prenom" => "Sam", "nom" => "Petit", "arrivee" => "10:21")
);

// questions de la FAQ : question => reponse
$faq = array(
    "À quoi sert Medigo ?" => "Medigo vous permet de signaler votre arrivée au cabinet sur la tablette de l'entrée. Vous êtes ajouté à la file d'attente de votre médecin, sans passer au comptoir.",
    "Dois-je obligatoirement créer un compte ?" => "Non. Votre nom et votre prénom suffisent pour signaler votre arrivée. Avec un compte vous pouvez aussi recevoir et ajouter vos documents, et voir l'historique de vos passages.",
    "Comment est calculé le temps d'attente ?" => "L'attente estimée c'est le nombre de personnes avant vous multiplié par la durée moyenne des consultations de votre médecin ce jour-là.",
    "Comment saurai-je que c'est mon tour ?" => "Votre médecin suit sa salle d'attente en direct et vous appelle quand c'est votre tour. Votre statut passe alors de « en attente » à « en consultation ».",
    "Mes informations sont-elles protégées ?" => "Oui. Seul votre prénom s'affiche sur la tablette et chaque médecin ne voit que sa propre file. La tablette vous déconnecte après 1 minute sans activité.",
    "Je n'ai pas de compte : comment récupérer mes documents ?" => "Sans compte, les documents vous sont remis en main propre par votre médecin.",
    "Puis-je prendre rendez-vous avec Medigo ?" => "Non, Medigo gère seulement l'arrivée au cabinet et la file d'attente. Pour prendre rendez-vous il faut contacter votre cabinet.",
    "J'ai oublié mon mot de passe, que faire ?" => "Sur la page de connexion, cliquez sur « Mot de passe oublié » et suivez les instructions reçues par mail."
);
?>
