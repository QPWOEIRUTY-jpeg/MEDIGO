<?php
// Donnees de test, en attendant la base de donnees.
// Ce fichier est inclus dans les pages avec include "php/data.php";

$medecin = "Dr Camille Martin";

date_default_timezone_set("Europe/Paris");

// file d'attente : elle est enregistree dans data/file-attente.json
// (comme ca, quand le medecin appelle un patient, ca reste enregistre)
$fichier_file = __DIR__ . "/../data/file-attente.json";
$tous_les_patients = json_decode(file_get_contents($fichier_file), true);

// on garde seulement les patients encore en attente, dans l'ordre d'arrivee
$file = array();
foreach ($tous_les_patients as $patient) {
    if ($patient["statut"] == "en attente") {
        $file[] = $patient;
    }
}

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
