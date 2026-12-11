# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Christinova |
| ETU 1 (numéro étudiant du membre 1) | ETU003992 |
| Membre 2 (user git) | … |
| ETU 2 (numéro étudiant du membre 2) | … |
| Contexte choisi (gargote, papeterie, autre) | Immobilier |
| Nom du projet | Imoget |
| Adresse du dépôt Git | https://github.com/Christinova/Flight.git  |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`
En cous
---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …
    -Routage
    -Et cr
---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | À faire | … |
| 2 | Commandes et lignes de commande | À faire | … |
| 3 | Tri, recherche et filtres | À faire | … |
| 4 | Formulaires complets | En cours | 11/12/26 |
| 5 | Suppression logique et suppression définitive | À faire | … |
| 6 | Tableau de bord | En cours | 11/12/26 |
| 7 | Profil et paramètres | Terminé | 11/12/26 |
| 8 | Navigation et retours à l'utilisateur | En cours | 11/12/26 |
| 9 | Design finalisé | À faire | … |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] |08/16/26| ETU1 |
| Liste des produits avec leur catégorie | [x] | 08/16/26 | ET1 |
| Détail d'un produit | [ ] | 08/16/26 | ETU1 |
| Création et modification d'un produit (prix, stock, catégorie) | [x ] | 08/16/26| ETU1 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [en cours] | 08/16/26 | ETU1 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**
On a créer 2 tables
 produit (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id      INTEGER NOT NULL REFERENCES users(id),
    categorie_id INTEGER NOT NULL REFERENCES categorie(id),
    titre        TEXT NOT NULL,
    description  TEXT NOT NULL,
    adresse      TEXT NULL,
    ville        TEXT NULL,
    prix         REAL NOT NULL,
    unite_prix   TEXT NOT NULL DEFAULT 'mois'
 );

 foreing key categorie_id: car une Categorie peut avoir plusieurs produit

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [ ] | 08/12/26 | ETU003992 |
| Création d'une commande avec plusieurs lignes | [ ] | … | … |
| Prix unitaire copié dans la ligne (`unit_price`) | [ ] | … | … |
| Total de la commande recalculé à chaque modification des lignes | [ ] | … | … |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ ] | … | … |
| Liste et détail d'une commande avec le client et les lignes | [ ] | … | … |
| Un utilisateur ne modifie que ses propres commandes | [ ] | … | … |
| Annulation d'une commande par le gestionnaire | [ ] | … | … |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

…

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 10/12/26 | ETU1 |
| Recherche textuelle avec délai de déclenchement | [x] | … | ETU1 |
| Filtres (statut, date, catégorie) | [x] | 10/12/26 | ETU1 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 10/12/26 | ETU1 |
| Message clair quand aucun résultat ne correspond | [x] | 10/12/26 | ETU1 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**
    
…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | Nom : 2–100 caractères; e-mail valide, maximum 150 caractères et unique; mot de passe : minimum 8 caractères et maximum 72 octets; confirmation identique | Erreur affichée sous le champ concerné; nom et e-mail conservés |
| Connexion | E-mail valide, maximum 150 caractères; mot de passe obligatoire, maximum 72 octets; limitation après trop d'échecs | Erreur d'e-mail ou d'identifiants affichée sous le champ concerné; e-mail conservé |
| Création et modification d'un bien | Titre : 3–150 caractères; type existant; adresse : 5–200 caractères; ville : 2–100 caractères; surface : 1–100 000 m², au plus 2 décimales; prix : supérieur à 0 et inférieur ou égal à 10 milliards, au plus 2 décimales; statut parmi les choix autorisés | Erreur près du champ concerné; toutes les valeurs saisies sont conservées |
| Filtres des biens et des locations (GET) | Recherche limitée à 100 caractères; type, statut, catégorie, tri, sens et page convertis ou limités aux valeurs autorisées | Valeurs de filtres conservées dans l'adresse et les champs |
| Suppression, restauration et suppression définitive | Identifiant numérique de route; bien existant, dans l'état attendu et appartenant à l'utilisateur connecté | Écran de confirmation avant suppression; réponse 404 si le bien n'est pas accessible |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Biens ajoutés aujourd'hui | [x] | 11/12/26 | ETU1 |
| Chiffre d'affaires encaissé | [ ] | — | — |
| Valeur affichée des biens disponibles (indicateur distinct du chiffre d'affaires) | [x] | 11/12/26 | ETU1 |
| Biens réservés et annonces de location réservées/louées | [x] | 11/12/26 | ETU1 |
| Choix de la période (7, 30, 90 jours ou 12 mois) | [x] | 11/12/26 | ETU1 |
| Graphique des annonces créées par jour ou par mois | [x] | 11/12/26 | ETU1 |
| Totaux comparés aux listes non filtrées | [x] | 11/12/26 | ETU1 |

**Adaptation au projet :** aucune table de commande, contrat ou paiement n'existe encore. Le tableau de bord affiche donc les annonces et les biens gérés. Les loyers/prix demandés sont identifiés comme valeurs affichées, jamais comme revenus encaissés. Le chiffre d'affaires restera à faire quand les transactions seront enregistrées.

**Type de graphique choisi et justification :** histogramme à deux séries (biens et locations), groupé par jour pour 7/30/90 jours et par mois sur 12 mois; cela distingue les deux listes et montre leur évolution.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT
    COUNT(*) AS total_biens_actifs,
    SUM(CASE WHEN statut = 'disponible' THEN 1 ELSE 0 END) AS disponibles,
    SUM(CASE WHEN statut = 'reserve' THEN 1 ELSE 0 END) AS reserves,
    SUM(CASE WHEN statut = 'vendu' THEN 1 ELSE 0 END) AS vendus,
    COALESCE(SUM(CASE WHEN statut = 'disponible' THEN prix ELSE 0 END), 0)
        AS valeur_affichee_disponible
FROM biens
WHERE deleted_at IS NULL;
```

Pour un compte non administrateur, le tableau de bord ajoute `AND user_id = ?`, comme la liste « Mes biens ». Pour le catalogue Location, le total des annonces disponibles utilise les mêmes conditions que `/produits` : `deleted_at IS NULL` et `statut = 'disponible'`.

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** POST de profil contenant `role=admin` avec un compte `agent` : le nom et l'e-mail sont modifiés, le rôle reste `agent`. Le même champ ajouté au POST de changement de mot de passe ne modifie pas le rôle. Vérification par CLI avec un compte temporaire. La modification d'e-mail est immédiate; la confirmation de la nouvelle adresse avant remplacement reste à traiter à l'étape 2 du niveau 3, partie 1.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte (parcours navigateur à vérifier)
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** à vérifier manuellement avant de clôturer l'étape.

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 4 | Assistant IA | Compléter les validations, erreurs par champ, conservation des saisies et protection contre le double envoi | Vérification de syntaxe PHP avec `php -l`; les parcours de formulaire restent à tester manuellement par le binôme | Contrôleurs et vues ajustés; le binôme doit relire, tester les cas valides/invalides et expliquer les règles avant la remise |
| 6 | Assistant IA | Créer un tableau de bord adapté aux données immobilières présentes | Vérification de syntaxe PHP et comparaison des agrégats aux requêtes des listes; parcours navigateur à vérifier par le binôme | Le tableau de bord affiche les biens et annonces; le vrai chiffre d'affaires attend l'enregistrement des ventes, contrats ou paiements |
| 7 | Assistant IA | Ajouter la modification des coordonnées et du mot de passe sur le profil | Vérification de syntaxe PHP; test CLI des deux formulaires avec `role=admin` ajouté artificiellement, le rôle est resté inchangé | Le binôme doit relire les requêtes à liste blanche et confirmer le fonctionnement dans le navigateur |
| 8 | Assistant IA | Préserver les filtres lors des retours depuis les détails/formulaires et ajouter des retours visuels d'action | Relecture des modifications; parcours retour/rafraîchissement et vérification dans le navigateur à réaliser par le binôme | Retours locaux limités aux filtres connus, messages flash accessibles, état d'envoi et consigne pour liste vide; étape à clôturer après parcours navigateur |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Dans la compréhension du projet 
Au lieu de gestion des locations de bien, 
Il a fait gestion de bien.
Les changements était trop flagrant car il n'avait pas suivi les fonctionnalité qu'on devait faire.
…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Une grande notion c'est que avant de lancer le projet c'est qu'on doit toujours migrer les données si il y avait un changement sinon rien ne marche.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
