# La base de données Medigo, expliquée simplement

Version 2 (décembre 2026). Les scripts sont dans le dossier [`sql/`](../sql).

## L'idée générale

Medigo est vendu à un **groupe de santé** (ex. un groupe qui a deux centres dans la même ville).
Tout est rangé comme des boîtes les unes dans les autres :

```
Groupe  →  Centres  →  Salles (salles d'attente et bureaux)
   └──→  Utilisateurs (patients, médecins, admins)
```

- Un **patient** appartient au groupe entier : il peut aller dans n'importe quel centre, et ses documents sont visibles par les médecins de tout le groupe.
- Un **médecin** travaille dans **un seul centre**.
- Un **admin** (= secrétaire) gère tout le groupe et choisit le centre affiché avec un menu en haut à droite.

## Le schéma

![Schéma de la base](medigo-bdd.png)

Version modifiable : [`medigo-bdd.drawio`](medigo-bdd.drawio), à ouvrir sur https://app.diagrams.net.

Version texte (affichée par GitHub) :

```mermaid
erDiagram
    Groupe ||--|{ Centre : possede
    Groupe ||--o{ Utilisateur : regroupe
    Groupe ||--o{ Faq : affiche
    Groupe ||--o{ Parametre : regle
    Centre ||--o{ Salle : contient
    Centre ||--o{ Utilisateur : "emploie (medecins)"
    Specialite ||--o{ Utilisateur : "a (medecins)"
    Salle ||--o{ Utilisateur : "salle d'attente / bureau"
    Utilisateur ||--o{ Passage : "attend (patient)"
    Utilisateur ||--o{ Passage : "recoit (medecin)"
    Utilisateur ||--o{ Document : possede
    Utilisateur ||--o{ Document : depose
```

## Les tables une par une

| Table | Une ligne = | Ce qu'il faut retenir |
|---|---|---|
| **Groupe** | un groupe de santé (le client) | Tout le reste pointe vers lui. |
| **Centre** | un lieu avec une adresse et une borne | Appartient à un groupe. |
| **Specialite** | une spécialité (Pédiatrie...) | Le nom est `UNIQUE` : pas deux fois « Pédiatrie ». |
| **Salle** | une salle d'attente ou un bureau | `etage`, `indication` (« 1er étage, à gauche ») et `couleur` servent à guider le patient sur la borne. |
| **Utilisateur** | un patient, un médecin ou un admin | Une seule table avec une colonne `role`. Les colonnes « médecin » restent vides (`NULL`) pour les patients. |
| **Passage** | l'arrivée d'un patient chez un médecin | C'est la file d'attente **et** l'historique. |
| **Document** | un fichier d'un patient | On stocke le **chemin** du fichier, pas le fichier lui-même. |
| **Faq** | une question / réponse | Modifiable par l'admin. `ordre` = position. |
| **Parametre** | un texte réglable (téléphone, mentions...) | Une ligne par réglage, rangée par `cle`. |

## Les choix importants (à savoir expliquer à l'oral)

**Comment un médecin redevient absent chaque nuit ?**
On ne stocke pas « oui/non », on stocke la **date** du jour où la secrétaire l'a coché (`date_presence`).
Il est présent si `date_presence = CURDATE()` (la date d'aujourd'hui). Le lendemain, la date ne correspond plus : il est absent tout seul, sans programme à lancer la nuit.

**Comment le patient sait où aller ?**
Chaque médecin a une `id_salle_attente` et un `id_bureau` (deux clés étrangères vers `Salle`).
Après la borne, on affiche la salle d'attente du médecin choisi, son étage, l'indication et la couleur, plus le nombre de patients avant lui (requête n°4).

**Patient sans compte / avec compte**
Sans compte : seulement nom + prénom, on l'ajoute à la file sans vérifier s'il existe déjà.
Avec compte : il se connecte avec son **courriel** (unique). Téléphone et date de naissance sont alors obligatoires.
Deux patients peuvent s'appeler pareil (Ali Mohamed / Mohamed Ali) : ce qui les distingue, c'est `id_utilisateur`.

**Les règles `CHECK`**
Ce sont des règles que MySQL vérifie à chaque ajout. Exemple : un médecin doit avoir un n° RPPS et un centre. Si le site essaie d'enregistrer un médecin sans RPPS, MySQL refuse.

**La pop-up chez le médecin**
`Passage.notifie` vaut `FALSE` quand le patient arrive. La page du médecin regarde régulièrement s'il y a des passages non notifiés, affiche la pop-up (« Patient X est arrivé, 09:55 »), puis les passe à `TRUE`.

**Combien de temps on garde l'historique ?**
1 an, puis suppression (requête n°17). La CNIL demande de ne garder les données personnelles que le temps nécessaire ; une file d'attente n'est pas un dossier médical, un an suffit pour faire des statistiques.

**Pourquoi `START TRANSACTION` ... `COMMIT` ?**
Quand une action touche plusieurs lignes (ex. créer le patient **puis** son passage), la transaction garantit que soit tout est enregistré, soit rien. Dans les scripts de démo on met `ROLLBACK` pour annuler et garder les données de test intactes.

## Ce qui a changé depuis la version 1

- Nouvelle table `Groupe` ; `Cabinet` devient `Centre`.
- `Salle` : ajout de `etage`, `indication`, `couleur`.
- `Utilisateur` : ajout de `date_naissance`, `telephone`, `actif`, `id_groupe`, `id_salle_attente` + `id_bureau` (au lieu d'une seule salle), `date_presence`.
- `Passage` : statut `termine` renommé `vu` ; ajout de `avec_rdv` et `notifie`.
- Nouvelles tables `Faq` et `Parametre`.
