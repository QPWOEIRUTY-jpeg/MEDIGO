-- =============================================================
--  Medigo — Script 3/3 : requêtes utiles pour le site (version 2)
--  À exécuter après 01 et 02.
--  Les nombres écrits ici (id 2, centre 1...) correspondent aux données
--  de test : dans le site PHP, ils seront remplacés par les valeurs
--  choisies par l'utilisateur (requêtes préparées, avec des « ? »).
--
--  Sommaire
--    BORNE    1 à 4
--    COMPTES  5 à 6
--    ADMIN    7 à 9 et 16 à 18
--    MÉDECIN  10 à 13
--    DOCUMENTS 14 à 15
-- =============================================================

USE medigo;

-- Les accents (é, è...) sont envoyés en UTF-8
SET NAMES utf8mb4;


-- =============================== BORNE ===============================

-- -------------------------------------------------------------
-- 1. Borne du centre 1 : les médecins PRÉSENTS aujourd'hui,
--    avec leur spécialité et le nombre de patients qui attendent.
--    Présent = date_presence est la date du jour.
-- -------------------------------------------------------------
SELECT m.id_utilisateur,
       CONCAT('Dr ', m.prenom, ' ', m.nom) AS medecin,
       s.libelle AS specialite,
       (SELECT COUNT(*)
        FROM Passage p
        WHERE p.id_medecin = m.id_utilisateur
          AND p.statut = 'en_attente'
          AND DATE(p.heure_arrivee) = CURDATE()) AS nb_en_attente
FROM Utilisateur m
LEFT JOIN Specialite s ON s.id_specialite = m.id_specialite
WHERE m.role = 'medecin'
  AND m.actif = TRUE
  AND m.id_centre = 1
  AND m.date_presence = CURDATE()
ORDER BY m.nom;


-- -------------------------------------------------------------
-- 2. Borne : arrivée d'un patient SANS compte (nom + prénom)
--    chez le Dr Benali (id 2), « Je n'ai pas de rendez-vous ».
--    On ne cherche pas s'il existe déjà : on le crée et on l'ajoute.
--    LAST_INSERT_ID() = l'id que MySQL vient de donner au patient.
-- -------------------------------------------------------------
START TRANSACTION;

INSERT INTO Utilisateur (nom, prenom, role, id_groupe)
VALUES ('Garnier', 'Inès', 'patient', 1);

INSERT INTO Passage (id_medecin, id_patient, avec_rdv)   -- heure et statut : valeurs par défaut
VALUES (2, LAST_INSERT_ID(), FALSE);

SELECT * FROM Passage WHERE id_passage = LAST_INSERT_ID();

ROLLBACK;   -- démo : on annule. Dans le site, ce sera COMMIT.


-- -------------------------------------------------------------
-- 3. Borne : arrivée d'un patient AVEC compte (Lucas, id 6)
--    chez le Dr Lefèvre (id 3), « J'ai un rendez-vous ».
-- -------------------------------------------------------------
START TRANSACTION;
INSERT INTO Passage (id_medecin, id_patient, avec_rdv) VALUES (3, 6, TRUE);
ROLLBACK;


-- -------------------------------------------------------------
-- 4. Borne, écran de fin pour le passage n°4 (Ali Mohamed) :
--    « Installez-vous en <salle>, <indication>.
--      Il y a <n> patient(s) avant vous. »
--    La sous-requête compte ceux du même médecin arrivés avant lui.
--    (C'est indicatif : le médecin peut appeler dans un autre ordre.)
-- -------------------------------------------------------------
SELECT sa.nom        AS salle_attente,
       sa.etage,
       sa.indication,
       sa.couleur,
       (SELECT COUNT(*)
        FROM Passage avant
        WHERE avant.id_medecin = p.id_medecin
          AND avant.statut = 'en_attente'
          AND DATE(avant.heure_arrivee) = CURDATE()
          AND avant.heure_arrivee < p.heure_arrivee) AS patients_avant
FROM Passage p
JOIN Utilisateur m ON m.id_utilisateur = p.id_medecin
JOIN Salle sa      ON sa.id_salle = m.id_salle_attente
WHERE p.id_passage = 4;


-- ============================== COMPTES ==============================

-- -------------------------------------------------------------
-- 5. Connexion : retrouver un compte actif par son courriel.
--    Le mot de passe crypté est ensuite vérifié en PHP
--    avec password_verify().
-- -------------------------------------------------------------
SELECT id_utilisateur, nom, prenom, role, id_groupe, id_centre, mot_de_passe
FROM Utilisateur
WHERE courriel = 'lucas.durand@example.com'
  AND actif = TRUE;


-- -------------------------------------------------------------
-- 6. Inscription d'un patient (le hash vient de password_hash() en PHP)
-- -------------------------------------------------------------
START TRANSACTION;
INSERT INTO Utilisateur (nom, prenom, date_naissance, telephone, courriel, mot_de_passe, role, id_groupe)
VALUES ('Petit', 'Hugo', '2001-02-03', '06 00 00 00 00', 'hugo.petit@example.com',
        '$2y$10$duVsWWRVpmqUygCYSSNhvuYvI/KH5bUnoYz0jGe9l03qrhlXaATtK', 'patient', 1);
ROLLBACK;


-- =============================== ADMIN ===============================

-- -------------------------------------------------------------
-- 7. Admin : la liste des centres du groupe 1
--    (pour le menu déroulant « changer de centre » en haut à droite)
-- -------------------------------------------------------------
SELECT id_centre, nom
FROM Centre
WHERE id_groupe = 1
ORDER BY nom;


-- -------------------------------------------------------------
-- 8. Admin : les médecins du centre choisi (1), avec leur salle
--    d'attente, leur bureau et s'ils sont présents aujourd'hui.
--    Deux jointures sur Salle : on lui donne deux surnoms (sa, bu).
-- -------------------------------------------------------------
SELECT m.id_utilisateur,
       CONCAT('Dr ', m.prenom, ' ', m.nom) AS medecin,
       s.libelle AS specialite,
       sa.nom    AS salle_attente,
       bu.nom    AS bureau,
       (m.date_presence = CURDATE()) AS present   -- 1 = présent, 0 = absent
FROM Utilisateur m
LEFT JOIN Specialite s ON s.id_specialite = m.id_specialite
LEFT JOIN Salle sa     ON sa.id_salle = m.id_salle_attente
LEFT JOIN Salle bu     ON bu.id_salle = m.id_bureau
WHERE m.role = 'medecin'
  AND m.id_centre = 1
ORDER BY m.nom;


-- -------------------------------------------------------------
-- 9. Admin : cocher / décocher la présence du Dr Garcia (id 4)
-- -------------------------------------------------------------
START TRANSACTION;
UPDATE Utilisateur SET date_presence = CURDATE() WHERE id_utilisateur = 4;   -- présent
UPDATE Utilisateur SET date_presence = NULL      WHERE id_utilisateur = 4;   -- absent
ROLLBACK;


-- ============================== MÉDECIN ==============================

-- -------------------------------------------------------------
-- 10. Médecin : ma file du jour (Dr Benali, id 2), par ordre d'arrivée
-- -------------------------------------------------------------
SELECT p.id_passage, u.nom, u.prenom, p.statut, p.avec_rdv,
       DATE_FORMAT(p.heure_arrivee, '%H:%i') AS arrivee
FROM Passage p
JOIN Utilisateur u ON u.id_utilisateur = p.id_patient
WHERE p.id_medecin = 2
  AND DATE(p.heure_arrivee) = CURDATE()
  AND p.statut IN ('en_attente', 'en_consultation')
ORDER BY p.heure_arrivee;


-- -------------------------------------------------------------
-- 11. Médecin : pop-up « Le patient X est arrivé (heure) ».
--     a) La page du médecin demande toutes les X secondes s'il y a
--        des arrivées pas encore notifiées...
-- -------------------------------------------------------------
SELECT p.id_passage, u.prenom, u.nom,
       DATE_FORMAT(p.heure_arrivee, '%H:%i') AS heure
FROM Passage p
JOIN Utilisateur u ON u.id_utilisateur = p.id_patient
WHERE p.id_medecin = 2
  AND p.notifie = FALSE;

--     b) ... puis, une fois la pop-up affichée, on les marque
--        pour ne pas la réafficher.
START TRANSACTION;
UPDATE Passage SET notifie = TRUE
WHERE id_medecin = 2 AND notifie = FALSE;
ROLLBACK;


-- -------------------------------------------------------------
-- 12. Médecin : appeler un patient (passage n°4).
--     Pas forcément le premier arrivé (ex. selon le planning).
--     Le patient en cours passe automatiquement à « vu ».
-- -------------------------------------------------------------
START TRANSACTION;

UPDATE Passage
SET statut = 'vu', heure_fin = NOW()
WHERE id_medecin = 2
  AND statut = 'en_consultation';

UPDATE Passage
SET statut = 'en_consultation', heure_appel = NOW()
WHERE id_passage = 4;

SELECT id_passage, id_patient, statut, heure_appel, heure_fin
FROM Passage
WHERE id_medecin = 2 AND DATE(heure_arrivee) = CURDATE()
ORDER BY heure_arrivee;

ROLLBACK;   -- démo : on annule. Dans le site, ce sera COMMIT.


-- -------------------------------------------------------------
-- 13. Médecin : chercher un patient du jour par nom OU prénom
--     LIKE 'ali%' = qui commence par « ali » (majuscules ignorées)
--     → trouve Ali Mohamed ET Mohamed Ali
-- -------------------------------------------------------------
SELECT p.id_passage, u.nom, u.prenom, p.statut,
       DATE_FORMAT(p.heure_arrivee, '%H:%i') AS arrivee
FROM Passage p
JOIN Utilisateur u ON u.id_utilisateur = p.id_patient
WHERE p.id_medecin = 2
  AND DATE(p.heure_arrivee) = CURDATE()
  AND (u.nom LIKE 'ali%' OR u.prenom LIKE 'ali%');


-- ============================= DOCUMENTS =============================

-- -------------------------------------------------------------
-- 14. Patient : mes documents (Lucas, id 6), avec qui les a déposés
-- -------------------------------------------------------------
SELECT d.id_document, d.titre, d.type, d.date_depot,
       CONCAT(dep.prenom, ' ', dep.nom) AS depose_par,
       dep.role AS role_deposant
FROM Document d
JOIN Utilisateur dep ON dep.id_utilisateur = d.id_deposant
WHERE d.id_proprietaire = 6
ORDER BY d.date_depot DESC;


-- -------------------------------------------------------------
-- 15. Médecin (id 5, centre Sud) : documents du patient 6.
--     Autorisé seulement si le médecin et le patient sont du même
--     groupe : la jointure sur id_groupe le vérifie.
-- -------------------------------------------------------------
SELECT d.id_document, d.titre, d.type, d.fichier, d.date_depot
FROM Document d
JOIN Utilisateur pat ON pat.id_utilisateur = d.id_proprietaire
JOIN Utilisateur med ON med.id_groupe = pat.id_groupe
WHERE d.id_proprietaire = 6
  AND med.id_utilisateur = 5
  AND med.role = 'medecin'
ORDER BY d.date_depot DESC;


-- ======================= ADMIN : ARCHIVE ET TEXTES =======================

-- -------------------------------------------------------------
-- 16. Admin : archive d'un jour (hier) pour le centre 1
-- -------------------------------------------------------------
SELECT CONCAT(u.prenom, ' ', u.nom) AS patient,
       CONCAT('Dr ', m.nom) AS medecin,
       p.heure_arrivee AS arrive_le,
       p.heure_fin     AS cloture_le,
       p.statut
FROM Passage p
JOIN Utilisateur u ON u.id_utilisateur = p.id_patient
JOIN Utilisateur m ON m.id_utilisateur = p.id_medecin
WHERE m.id_centre = 1
  AND DATE(p.heure_arrivee) = CURDATE() - INTERVAL 1 DAY
ORDER BY p.heure_arrivee;


-- -------------------------------------------------------------
-- 17. Admin : purge de l'historique (passages de plus d'un an).
--     Principe RGPD : ne garder les données que le temps utile.
--     Le site peut lancer cette requête à chaque connexion admin,
--     ou avec un bouton « Supprimer l'historique ».
-- -------------------------------------------------------------
START TRANSACTION;
DELETE FROM Passage
WHERE heure_arrivee < NOW() - INTERVAL 1 YEAR;
SELECT ROW_COUNT() AS passages_supprimes;   -- doit afficher 1 (le passage n°10)
ROLLBACK;


-- -------------------------------------------------------------
-- 18. Admin : textes du site (FAQ dans l'ordre + un paramètre)
-- -------------------------------------------------------------
SELECT question, reponse FROM Faq WHERE id_groupe = 1 ORDER BY ordre;

SELECT valeur FROM Parametre
WHERE id_groupe = 1 AND cle = 'contact_telephone';


-- -------------------------------------------------------------
-- 19. Statistiques : patients vus par médecin ce mois-ci,
--     et temps d'attente moyen (en minutes)
-- -------------------------------------------------------------
SELECT CONCAT('Dr ', m.prenom, ' ', m.nom) AS medecin,
       COUNT(*) AS nb_vus,
       ROUND(AVG(TIMESTAMPDIFF(MINUTE, p.heure_arrivee, p.heure_appel))) AS attente_moyenne_min
FROM Passage p
JOIN Utilisateur m ON m.id_utilisateur = p.id_medecin
WHERE p.statut = 'vu'
  AND p.heure_arrivee >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
GROUP BY m.id_utilisateur, m.prenom, m.nom
ORDER BY nb_vus DESC;
