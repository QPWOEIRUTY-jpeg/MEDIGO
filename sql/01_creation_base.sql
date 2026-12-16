-- =============================================================
--  Medigo — Base de données (version 2)
--  Script 1/3 : création de la base et des tables
--  SGBD : MySQL / MariaDB (XAMPP) — moteur InnoDB, encodage utf8mb4
--
--  Nouveautés par rapport à la version 1 :
--   - table Groupe : un groupe de santé possède plusieurs centres
--   - Cabinet devient Centre (et appartient à un groupe)
--   - Salle : étage, indication pour s'y rendre, couleur
--   - Utilisateur : date de naissance, téléphone, présence du jour,
--     salle d'attente + bureau pour les médecins, compte activé ou non
--   - Passage : statut « vu », rendez-vous oui/non, pop-up déjà affichée
--   - tables Faq et Parametre, modifiables par l'admin
--
--  Ordre de création : une table qui pointe vers une autre
--  (clé étrangère) doit être créée APRÈS elle.
-- =============================================================

-- On repart de zéro : on supprime l'ancienne base si elle existe
DROP DATABASE IF EXISTS medigo;
CREATE DATABASE medigo DEFAULT CHARACTER SET utf8mb4;

-- Sélectionne la base pour que les tables soient créées dedans
USE medigo;

-- Les accents (é, è...) sont envoyés en UTF-8
SET NAMES utf8mb4;


-- -------------------------------------------------------------
-- Groupe  (ex : « Groupe Médical Les Tilleuls »)
-- C'est le client qui achète Medigo. Tout est rangé sous un groupe.
-- -------------------------------------------------------------
CREATE TABLE Groupe (
    id_groupe   INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


-- -------------------------------------------------------------
-- Centre  (un lieu physique : une adresse, une borne)
-- Un centre appartient à 1 seul groupe, un groupe a 1..* centres.
-- -------------------------------------------------------------
CREATE TABLE Centre (
    id_centre   INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    adresse     VARCHAR(255) NOT NULL,
    telephone   VARCHAR(20),
    id_groupe   INT NOT NULL,
    FOREIGN KEY (id_groupe) REFERENCES Groupe(id_groupe)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


-- -------------------------------------------------------------
-- Specialite  (Médecine générale, Pédiatrie...)
-- -------------------------------------------------------------
CREATE TABLE Specialite (
    id_specialite INT AUTO_INCREMENT PRIMARY KEY,
    libelle       VARCHAR(100) NOT NULL UNIQUE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


-- -------------------------------------------------------------
-- Salle  (salles d'attente ET bureaux de consultation)
-- etage      : 0 = rez-de-chaussée, 1 = 1er étage, -1 = sous-sol
-- indication : phrase affichée sur la borne pour guider le patient
-- couleur    : code couleur (#RRGGBB) repris sur la borne et la porte
-- Une salle d'attente peut servir à plusieurs médecins.
-- -------------------------------------------------------------
CREATE TABLE Salle (
    id_salle    INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(50) NOT NULL,
    type        VARCHAR(20) NOT NULL DEFAULT 'consultation',
    etage       INT NOT NULL DEFAULT 0,
    indication  VARCHAR(255),
    couleur     CHAR(7),
    id_centre   INT NOT NULL,
    CHECK (type IN ('attente', 'consultation', 'examen', 'soins')),
    FOREIGN KEY (id_centre) REFERENCES Centre(id_centre)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


-- -------------------------------------------------------------
-- Utilisateur  (patients, médecins, administrateurs/secrétaires)
--
-- Tout le monde appartient à un groupe (id_groupe).
-- Patients et admins : tout le groupe → id_centre reste NULL.
-- Médecin : travaille dans 1 seul centre → id_centre obligatoire.
--
-- Patient SANS compte (borne, juste nom + prénom) :
--   courriel, mot_de_passe, telephone, date_naissance peuvent être NULL.
-- Patient AVEC compte : se connecte avec son courriel ;
--   téléphone et date de naissance obligatoires.
--
-- date_presence : la secrétaire coche « présent » → on y met la date
--   du jour. Le médecin est présent si date_presence = CURDATE().
--   Le lendemain, il redevient absent tout seul (pas de remise à zéro).
-- -------------------------------------------------------------
CREATE TABLE Utilisateur (
    id_utilisateur   INT AUTO_INCREMENT PRIMARY KEY,
    nom              VARCHAR(50) NOT NULL,
    prenom           VARCHAR(50) NOT NULL,
    date_naissance   DATE,
    telephone        VARCHAR(20),
    courriel         VARCHAR(255) UNIQUE,     -- identifiant de connexion
    mot_de_passe     VARCHAR(255),            -- crypté (hash), jamais en clair
    role             VARCHAR(20) NOT NULL DEFAULT 'patient',
    actif            BOOLEAN NOT NULL DEFAULT TRUE,  -- l'admin peut désactiver un compte
    id_groupe        INT NOT NULL,
    -- colonnes utiles seulement pour les médecins
    num_rpps         CHAR(11) UNIQUE,         -- n° RPPS (11 chiffres)
    id_centre        INT,
    id_specialite    INT,
    id_salle_attente INT,                     -- où le patient doit s'installer
    id_bureau        INT,                     -- où le médecin consulte
    date_presence    DATE,
    CHECK (role IN ('patient', 'medecin', 'admin')),
    -- un compte = courriel ET mot de passe, ou aucun des deux
    CHECK ((courriel IS NULL AND mot_de_passe IS NULL)
        OR (courriel IS NOT NULL AND mot_de_passe IS NOT NULL)),
    -- un patient avec compte donne son téléphone et sa date de naissance
    CHECK (role <> 'patient' OR courriel IS NULL
        OR (telephone IS NOT NULL AND date_naissance IS NOT NULL)),
    -- un médecin a un n° RPPS et un centre
    CHECK (role <> 'medecin' OR (num_rpps IS NOT NULL AND id_centre IS NOT NULL)),
    FOREIGN KEY (id_groupe)        REFERENCES Groupe(id_groupe),
    FOREIGN KEY (id_centre)        REFERENCES Centre(id_centre),
    FOREIGN KEY (id_specialite)    REFERENCES Specialite(id_specialite),
    FOREIGN KEY (id_salle_attente) REFERENCES Salle(id_salle),
    FOREIGN KEY (id_bureau)        REFERENCES Salle(id_salle)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


-- -------------------------------------------------------------
-- Passage  (l'arrivée d'un patient dans la file d'un médecin)
-- statut : en_attente (posé par la borne) → en_consultation → vu
--          (ou annule si le patient part)
-- avec_rdv : réponse à « J'ai un rendez-vous / Je n'en ai pas »
-- notifie  : FALSE tant que la pop-up « Patient X est arrivé »
--            n'a pas été affichée chez le médecin
-- Pas de table « historique » : les passages vus SONT l'historique.
-- On les garde 1 an (voir requête de purge dans 03_requetes.sql).
-- -------------------------------------------------------------
CREATE TABLE Passage (
    id_passage    INT AUTO_INCREMENT PRIMARY KEY,
    heure_arrivee DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    heure_appel   DATETIME,
    heure_fin     DATETIME,
    statut        VARCHAR(20) NOT NULL DEFAULT 'en_attente',
    avec_rdv      BOOLEAN NOT NULL DEFAULT TRUE,
    notifie       BOOLEAN NOT NULL DEFAULT FALSE,
    id_medecin    INT NOT NULL,
    id_patient    INT NOT NULL,
    CHECK (statut IN ('en_attente', 'en_consultation', 'vu', 'annule')),
    CHECK (heure_appel IS NULL OR heure_appel >= heure_arrivee),
    CHECK (heure_fin IS NULL OR heure_fin >= heure_arrivee),
    FOREIGN KEY (id_medecin) REFERENCES Utilisateur(id_utilisateur),
    FOREIGN KEY (id_patient) REFERENCES Utilisateur(id_utilisateur)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


-- -------------------------------------------------------------
-- Document  (ordonnances, analyses... d'un patient)
-- id_proprietaire : le patient à qui appartient le document
-- id_deposant     : qui l'a envoyé (le patient lui-même OU un médecin)
-- fichier         : chemin du fichier sur le serveur (pas le fichier)
-- Visibilité : tous les médecins du MÊME GROUPE que le patient
-- (tous les centres du groupe partagent la même base).
-- -------------------------------------------------------------
CREATE TABLE Document (
    id_document     INT AUTO_INCREMENT PRIMARY KEY,
    titre           VARCHAR(150) NOT NULL,
    type            VARCHAR(20) NOT NULL DEFAULT 'autre',
    fichier         VARCHAR(255) NOT NULL,
    date_depot      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_proprietaire INT NOT NULL,
    id_deposant     INT NOT NULL,
    CHECK (type IN ('ordonnance', 'compte_rendu', 'analyse', 'certificat', 'autre')),
    FOREIGN KEY (id_proprietaire) REFERENCES Utilisateur(id_utilisateur),
    FOREIGN KEY (id_deposant)     REFERENCES Utilisateur(id_utilisateur)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


-- -------------------------------------------------------------
-- Faq  (questions / réponses de la page FAQ, modifiables par l'admin)
-- ordre : position d'affichage (1 = en haut)
-- -------------------------------------------------------------
CREATE TABLE Faq (
    id_faq      INT AUTO_INCREMENT PRIMARY KEY,
    question    VARCHAR(255) NOT NULL,
    reponse     TEXT NOT NULL,
    ordre       INT NOT NULL DEFAULT 1,
    id_groupe   INT NOT NULL,
    FOREIGN KEY (id_groupe) REFERENCES Groupe(id_groupe)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


-- -------------------------------------------------------------
-- Parametre  (textes du site modifiables par l'admin)
-- Une ligne = un réglage, rangé par « clé » :
--   ex. cle = 'contact_telephone', valeur = '01 23 45 67 89'
-- Évite de créer une colonne par texte : on ajoute juste une ligne.
-- -------------------------------------------------------------
CREATE TABLE Parametre (
    id_parametre INT AUTO_INCREMENT PRIMARY KEY,
    cle          VARCHAR(50) NOT NULL,
    valeur       TEXT NOT NULL,
    id_groupe    INT NOT NULL,
    UNIQUE (cle, id_groupe),               -- une clé une seule fois par groupe
    FOREIGN KEY (id_groupe) REFERENCES Groupe(id_groupe)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;
