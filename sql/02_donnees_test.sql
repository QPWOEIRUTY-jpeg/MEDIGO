-- =============================================================
--  Medigo — Script 2/3 : données de test (version 2)
--  À exécuter APRÈS 01_creation_base.sql
--  Toutes les personnes, adresses et numéros sont fictifs.
--  Mot de passe de tous les comptes de test : Medigo2026!
--  (stocké crypté, sous forme de hash)
--
--  Les dates utilisent CURDATE() (= aujourd'hui) : la file d'attente
--  de test est donc toujours « celle du jour », quel que soit le
--  jour où on lance le script.
--  TIMESTAMP(CURDATE(), '09:30:00') = aujourd'hui à 9 h 30.
-- =============================================================

USE medigo;

-- Les accents (é, è...) sont envoyés en UTF-8
SET NAMES utf8mb4;

-- Un groupe de santé avec deux centres
INSERT INTO Groupe (id_groupe, nom)
VALUES (1, 'Groupe Médical Les Tilleuls');

INSERT INTO Centre (id_centre, nom, adresse, telephone, id_groupe)
VALUES (1, 'Les Tilleuls - Centre Nord', '12 rue de la République, 93000 Villeneuve', '01 23 45 67 89', 1),
       (2, 'Les Tilleuls - Centre Sud',  '5 avenue Victor Hugo, 93000 Villeneuve',   '01 98 76 54 32', 1);

-- Spécialités
INSERT INTO Specialite (id_specialite, libelle)
VALUES (1, 'Médecine générale'),
       (2, 'Pédiatrie'),
       (3, 'Dermatologie'),
       (4, 'Cardiologie');

-- Salles : 2 salles d'attente sur 2 étages au centre Nord, 1 au centre Sud
INSERT INTO Salle (id_salle, nom, type, etage, indication, couleur, id_centre)
VALUES (1, 'Salle d''attente A', 'attente',      0, 'Rez-de-chaussée, à droite de l''accueil', '#2E86DE', 1),
       (2, 'Salle d''attente B', 'attente',      1, '1er étage, à gauche en sortant de l''ascenseur', '#27AE60', 1),
       (3, 'Bureau 3',           'consultation', 0, NULL, NULL, 1),
       (4, 'Bureau 8',           'consultation', 1, NULL, NULL, 1),
       (5, 'Bureau 9',           'consultation', 1, NULL, NULL, 1),
       (6, 'Salle d''attente',   'attente',      0, 'Au fond du couloir', '#E67E22', 2),
       (7, 'Bureau 1',           'consultation', 0, NULL, NULL, 2);
-- '' (deux apostrophes) = une apostrophe dans un texte SQL

-- Utilisateurs
-- (on écrit les colonnes une fois, NULL = pas de valeur)
INSERT INTO Utilisateur
    (id_utilisateur, nom, prenom, date_naissance, telephone, courriel, mot_de_passe,
     role, id_groupe, num_rpps, id_centre, id_specialite, id_salle_attente, id_bureau, date_presence)
VALUES
    -- administrateur / secrétariat du groupe (pas de centre : il gère les deux)
    (1, 'Martin', 'Claire', NULL, '01 23 45 67 89', 'secretariat@medigo.test',
        '$2y$10$duVsWWRVpmqUygCYSSNhvuYvI/KH5bUnoYz0jGe9l03qrhlXaATtK',
        'admin', 1, NULL, NULL, NULL, NULL, NULL, NULL),
    -- médecins du centre Nord (2 et 3 présents aujourd'hui, 4 absent)
    (2, 'Benali', 'Karim', NULL, NULL, 'karim.benali@medigo.test',
        '$2y$10$duVsWWRVpmqUygCYSSNhvuYvI/KH5bUnoYz0jGe9l03qrhlXaATtK',
        'medecin', 1, '10000000001', 1, 1, 1, 3, CURDATE()),
    (3, 'Lefèvre', 'Sophie', NULL, NULL, 'sophie.lefevre@medigo.test',
        '$2y$10$duVsWWRVpmqUygCYSSNhvuYvI/KH5bUnoYz0jGe9l03qrhlXaATtK',
        'medecin', 1, '10000000002', 1, 2, 2, 4, CURDATE()),
    (4, 'Garcia', 'Paul', NULL, NULL, 'paul.garcia@medigo.test',
        '$2y$10$duVsWWRVpmqUygCYSSNhvuYvI/KH5bUnoYz0jGe9l03qrhlXaATtK',
        'medecin', 1, '10000000004', 1, 4, 2, 5, CURDATE() - INTERVAL 1 DAY),
    -- médecin du centre Sud
    (5, 'Nguyen', 'Thomas', NULL, NULL, 'thomas.nguyen@medigo.test',
        '$2y$10$duVsWWRVpmqUygCYSSNhvuYvI/KH5bUnoYz0jGe9l03qrhlXaATtK',
        'medecin', 1, '10000000003', 2, 3, 6, 7, CURDATE()),
    -- patients avec un compte (courriel + téléphone + date de naissance)
    (6, 'Durand', 'Lucas', '1998-04-12', '06 11 22 33 44', 'lucas.durand@example.com',
        '$2y$10$duVsWWRVpmqUygCYSSNhvuYvI/KH5bUnoYz0jGe9l03qrhlXaATtK',
        'patient', 1, NULL, NULL, NULL, NULL, NULL, NULL),
    (7, 'Moreau', 'Emma', '2015-09-30', '06 55 66 77 88', 'emma.moreau@example.com',
        '$2y$10$duVsWWRVpmqUygCYSSNhvuYvI/KH5bUnoYz0jGe9l03qrhlXaATtK',
        'patient', 1, NULL, NULL, NULL, NULL, NULL, NULL),
    -- patients sans compte (juste nom + prénom tapés sur la borne)
    -- deux homonymes inversés : c'est permis, chacun a son propre id
    (8,  'Ali',      'Mohamed', NULL, NULL, NULL, NULL, 'patient', 1, NULL, NULL, NULL, NULL, NULL, NULL),
    (9,  'Mohamed',  'Ali',     NULL, NULL, NULL, NULL, 'patient', 1, NULL, NULL, NULL, NULL, NULL, NULL),
    (10, 'Roux',     'Léa',     NULL, NULL, NULL, NULL, 'patient', 1, NULL, NULL, NULL, NULL, NULL, NULL),
    (11, 'Fontaine', 'Nathan',  NULL, NULL, NULL, NULL, 'patient', 1, NULL, NULL, NULL, NULL, NULL, NULL);

-- Passages d'aujourd'hui
INSERT INTO Passage (id_passage, heure_arrivee, heure_appel, heure_fin, statut, avec_rdv, notifie, id_medecin, id_patient)
VALUES
    -- Dr Benali (id 2) : un patient déjà vu, un en consultation, deux en attente
    (1, TIMESTAMP(CURDATE(), '08:45:00'), TIMESTAMP(CURDATE(), '08:50:00'), TIMESTAMP(CURDATE(), '09:10:00'), 'vu', TRUE, TRUE, 2, 10),
    (2, TIMESTAMP(CURDATE(), '09:30:00'), TIMESTAMP(CURDATE(), '09:50:00'), NULL, 'en_consultation', TRUE, TRUE, 2, 6),
    (3, TIMESTAMP(CURDATE(), '09:40:00'), NULL, NULL, 'en_attente', TRUE,  TRUE,  2, 8),
    (4, TIMESTAMP(CURDATE(), '09:55:00'), NULL, NULL, 'en_attente', FALSE, FALSE, 2, 9),
    -- Dr Lefèvre (id 3)
    (5, TIMESTAMP(CURDATE(), '09:58:00'), NULL, NULL, 'en_attente', TRUE, FALSE, 3, 7),
    -- Dr Nguyen (id 5), centre Sud
    (6, TIMESTAMP(CURDATE(), '10:02:00'), NULL, NULL, 'en_attente', TRUE, FALSE, 5, 11);

-- Passages des jours précédents (= l'historique / archive)
INSERT INTO Passage (id_passage, heure_arrivee, heure_appel, heure_fin, statut, avec_rdv, notifie, id_medecin, id_patient)
VALUES
    (7, TIMESTAMP(CURDATE() - INTERVAL 1 DAY, '14:00:00'), TIMESTAMP(CURDATE() - INTERVAL 1 DAY, '14:12:00'),
        TIMESTAMP(CURDATE() - INTERVAL 1 DAY, '14:30:00'), 'vu', TRUE, TRUE, 2, 6),
    (8, TIMESTAMP(CURDATE() - INTERVAL 3 DAY, '10:00:00'), TIMESTAMP(CURDATE() - INTERVAL 3 DAY, '10:25:00'),
        TIMESTAMP(CURDATE() - INTERVAL 3 DAY, '10:40:00'), 'vu', TRUE, TRUE, 3, 7),
    (9, TIMESTAMP(CURDATE() - INTERVAL 1 DAY, '16:00:00'), NULL, NULL, 'annule', FALSE, TRUE, 5, 10),
    -- un très vieux passage (plus d'un an) : sera effacé par la purge
    (10, TIMESTAMP(CURDATE() - INTERVAL 400 DAY, '11:00:00'), TIMESTAMP(CURDATE() - INTERVAL 400 DAY, '11:05:00'),
        TIMESTAMP(CURDATE() - INTERVAL 400 DAY, '11:20:00'), 'vu', TRUE, TRUE, 2, 6);

-- Documents (seuls les patients avec un compte en ont)
INSERT INTO Document (id_document, titre, type, fichier, date_depot, id_proprietaire, id_deposant)
VALUES
    -- déposé par le Dr Benali pour Lucas
    (1, 'Ordonnance angine', 'ordonnance',
        'uploads/documents/6/ordonnance_angine.pdf', TIMESTAMP(CURDATE() - INTERVAL 1 DAY, '14:30:00'), 6, 2),
    -- déposé par Lucas lui-même
    (2, 'Résultats prise de sang', 'analyse',
        'uploads/documents/6/prise_de_sang.pdf', TIMESTAMP(CURDATE() - INTERVAL 18 DAY, '18:20:00'), 6, 6),
    (3, 'Certificat de non contre-indication au sport', 'certificat',
        'uploads/documents/7/certificat_sport.pdf', TIMESTAMP(CURDATE() - INTERVAL 3 DAY, '10:40:00'), 7, 3),
    (4, 'Carnet de vaccination', 'autre',
        'uploads/documents/7/carnet_vaccination.pdf', TIMESTAMP(CURDATE() - INTERVAL 38 DAY, '20:00:00'), 7, 7);

-- FAQ
INSERT INTO Faq (question, reponse, ordre, id_groupe)
VALUES ('Dois-je créer un compte ?', 'Non. Vous pouvez signaler votre arrivée avec votre nom et prénom. Un compte sert à déposer vos documents.', 1, 1),
       ('Comment savoir quand c''est mon tour ?', 'Votre médecin vient vous chercher en salle d''attente. La borne vous indique combien de personnes sont avant vous.', 2, 1),
       ('Qui peut voir mes documents ?', 'Seuls les médecins du groupe, pour préparer votre consultation.', 3, 1);

-- Paramètres (textes modifiables par l'admin)
INSERT INTO Parametre (cle, valeur, id_groupe)
VALUES ('contact_telephone', '01 23 45 67 89', 1),
       ('contact_courriel',  'contact@tilleuls.test', 1),
       ('message_accueil_borne', 'Bienvenue au Groupe Médical Les Tilleuls', 1),
       ('mentions_legales', 'Site réalisé dans le cadre d''un projet scolaire. Données fictives.', 1);

-- Vérification : nombre de lignes par table
SELECT 'Groupe' AS nom_table, COUNT(*) AS nb_lignes FROM Groupe
UNION ALL SELECT 'Centre',      COUNT(*) FROM Centre
UNION ALL SELECT 'Specialite',  COUNT(*) FROM Specialite
UNION ALL SELECT 'Salle',       COUNT(*) FROM Salle
UNION ALL SELECT 'Utilisateur', COUNT(*) FROM Utilisateur
UNION ALL SELECT 'Passage',     COUNT(*) FROM Passage
UNION ALL SELECT 'Document',    COUNT(*) FROM Document
UNION ALL SELECT 'Faq',         COUNT(*) FROM Faq
UNION ALL SELECT 'Parametre',   COUNT(*) FROM Parametre;
