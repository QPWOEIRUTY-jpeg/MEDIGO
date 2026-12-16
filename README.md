# Medigo

Borne d'accueil pour centres médicaux. Le patient signale son arrivée sur une tablette,
choisit son médecin et sait dans quelle salle d'attente s'installer. Le médecin est prévenu
sur son ordinateur et gère sa file d'attente. Un groupe de santé peut gérer plusieurs centres.

Projet scolaire (groupe de 6) · soutenance le 22 janvier 2027.

## Comment le dépôt est rangé

```
MEDIGO/
├── README.md            ← ce fichier
├── index.php            ← pages du site (PHP ou HTML), à la racine
├── faq.php
├── appeler-patient.php
├── choix_medecins.html
├── mes_documents.html
├── ...
├── php/                 ← morceaux communs : header.php, footer.php, data.php
├── css/                 ← style.css (commun) + un CSS par page, même nom que la page
├── images/              ← logos et images
├── data/                ← fausses données en JSON, en attendant la base
├── sql/                 ← la base de données MySQL (à lancer dans l'ordre)
│   ├── 01_creation_base.sql   crée la base et les tables
│   ├── 02_donnees_test.sql    remplit avec des données inventées
│   └── 03_requetes.sql        les requêtes dont le site a besoin
└── docs/                ← explications
    ├── base-de-donnees.md     la base expliquée table par table
    ├── medigo-bdd.drawio      le schéma (modifiable sur app.diagrams.net)
    └── medigo-bdd.png         le schéma en image
```

## Règles pour ajouter un fichier

- Une page va **à la racine** ; son CSS va dans **`css/`** avec le **même nom** (`mes_documents.html` ↔ `css/mes_documents.css`).
- Noms en minuscules, sans espace ni accent, mots séparés par `_` ou `-`.
- Une image va dans `images/`, un script SQL dans `sql/`, une explication dans `docs/`.
- On n'envoie pas deux fois le même fichier (`page.html.html`) : en cas d'erreur, on renomme.

## Installer la base dans XAMPP

1. Lancer **Apache** et **MySQL** dans le panneau XAMPP.
2. Ouvrir http://localhost/phpmyadmin, onglet **Importer**.
3. Importer `sql/01_creation_base.sql`, puis `sql/02_donnees_test.sql`.
   ⚠️ Le script 01 supprime la base `medigo` si elle existe déjà.
4. Copier une requête de `sql/03_requetes.sql` dans l'onglet **SQL** pour l'essayer.

Comptes de test, mot de passe `Medigo2026!` : `secretariat@medigo.test` (admin),
`karim.benali@medigo.test` (médecin), `lucas.durand@example.com` (patient).
Toutes les personnes des données de test sont inventées.
