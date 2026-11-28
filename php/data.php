<?php
// Données fictives (pas de base de données pour l'instant)

$medecins = [
    1 => ["nom" => "Dr Camille Martin", "specialite" => "Médecine générale", "salle" => "Salle A", "duree" => 15],
    2 => ["nom" => "Dr Sarah Bernard",  "specialite" => "Dermatologie",       "salle" => "Salle B", "duree" => 20],
    3 => ["nom" => "Dr Hugo Petit",     "specialite" => "Cardiologie",        "salle" => "Salle C", "duree" => 25],
];

// File d'attente du médecin connecté (Dr Camille Martin)
$file = [
    ["prenom" => "Alex", "nom" => "Moreau", "arrivee" => "10:10", "statut" => "en attente"],
    ["prenom" => "Léa",  "nom" => "Robert", "arrivee" => "10:15", "statut" => "en attente"],
    ["prenom" => "Sam",  "nom" => "Petit",  "arrivee" => "10:21", "statut" => "en attente"],
];

$documents = [
    ["titre" => "Ordonnance",          "medecin" => "Dr Camille Martin", "date" => "20/10/2026", "type" => "PDF"],
    ["titre" => "Résultats d'analyse", "medecin" => "Dr Sarah Bernard",  "date" => "12/09/2026", "type" => "PDF"],
];

$historique_patient = [
    ["date" => "20/10/2026", "medecin" => "Dr Camille Martin", "statut" => "Terminée"],
    ["date" => "12/09/2026", "medecin" => "Dr Sarah Bernard",  "statut" => "Terminée"],
];

$historique_medecin = [
    ["patient" => "Camille Dupont", "date" => "20/10/2026", "statut" => "Terminée"],
    ["patient" => "Alex Moreau",    "date" => "19/10/2026", "statut" => "Terminée"],
    ["patient" => "Léa Robert",     "date" => "18/10/2026", "statut" => "Terminée"],
];

$chiffres = ["arrives" => 12, "attente" => 3, "terminees" => 8];

// Protection des données affichées
function e($texte) {
    return htmlspecialchars($texte, ENT_QUOTES, "UTF-8");
}
