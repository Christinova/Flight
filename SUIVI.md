# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Christinova |
| ETU 1 (numéro étudiant du membre 1) | ETU003992 |
| Membre 2 (user git) | Ashniavo |
| ETU 2 (numéro étudiant du membre 2) | ETU004080 |
| Contexte choisi (gargote, papeterie, autre) | Immobilier |
| Nom du projet | Flight |
| Adresse du dépôt Git | https://github.com/Christinova/Flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** La suppression définitive des biens doit être limitée au rôle administrateur; ce contrôle reste à ajouter. Le test avec une personne extérieure au binôme reste aussi à faire pour l’étape 9.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | En cours | non renseignée |
| 2 | Commandes et lignes de commande | Terminé | 2026-12-10 |
| 3 | Tri, recherche et filtres | Terminé | 2026-12-10 |
| 4 | Formulaires complets | En cours | 2026-12-11 |
| 5 | Suppression logique et suppression définitive | En cours | non renseignée |
| 6 | Tableau de bord | En cours | non renseignée |
| 7 | Profil et paramètres | En cours | non renseignée |
| 8 | Navigation et retours à l'utilisateur | En cours | non renseignée |
| 9 | Design finalisé | En cours | non renseignée |
| 10 | Jalon final et démonstration | Terminé | 2026-12-11 |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 2026-12-08 | ETU 1 |
| Liste des produits avec leur catégorie | [x] | 2026-12-08 | ETU 1 |
| Détail d'un produit | [x] | 2026-12-08 | ETU 1 |
| Création et modification d'un produit (prix, stock, catégorie) | [ ] À faire | non renseignée | non renseigné |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [ ] En cours : lecture faite, écriture à faire | non renseignée | ETU 1 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Les tables s'appellent `categorie` et `produit`. Une catégorie regroupe plusieurs produits, et chaque produit a une seule catégorie (`categorie_id`, obligatoire).
Chaque produit appartient aussi à un utilisateur (`user_id`, obligatoire). Les clés étrangères sont activées avec `PRAGMA foreign_keys = ON`.
Le prix est obligatoire (`REAL NOT NULL`), avec une unité limitée à jour, semaine ou mois, et le statut à une liste de valeurs (`CHECK`).
Limites actuelles : aucune contrainte n'empêche un prix négatif, et il n'y a pas de stock. La disponibilité d'une location est suivie par le champ `statut`.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 2026-12-10 | ETU2 |
| Création d'une commande avec plusieurs lignes | [x] | 2026-12-10 | ETU2 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 2026-12-10 | ETU2 |
| Total de la commande recalculé à chaque modification des lignes | [x] | 2026-12-10 | ETU2 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 2026-12-10 | ETU2 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 2026-12-10 | ETU2 |
| Un utilisateur ne modifie que ses propres commandes | [x] | 2026-12-10 | ETU2 |
| Annulation d'une commande par le gestionnaire | [x] | 2026-12-10 | ETU2 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total est la somme des `quantity * unit_price` de toutes les lignes, calculée en SQL avec `SUM`.
Il est recalculé à la création et à chaque modification des lignes, dans la même transaction.
Le prix est copié dans la ligne pour qu'un changement de prix du bien ne modifie pas les commandes existantes.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

L'utilisateur A crée une commande, puis l'utilisateur B (rôle agent) tente de l'ouvrir et de la modifier par son adresse.
Résultat : erreur 404 « Commande introuvable » dans les deux cas, et la commande n'apparaît pas dans la liste de B.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 2026-12-10 | ETU 1 |
| Recherche textuelle avec délai de déclenchement | [ x] | 2026-12-10| ETU 1 |
| Filtres (statut, date, catégorie) | [ x] | 2026-12-10| | ETU 1 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 2026-12-10 | ETU 1 |
| Message clair quand aucun résultat ne correspond | [x] | 2026-12-10 | ETU 1 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le formulaire de la page « Biens » envoie les filtres en GET, ils apparaissent donc dans l'adresse (`/biens?statut=disponible`).
`BienController` lit et contrôle ces valeurs, puis les transmet à `BienModel`.
`BienModel` ajoute les conditions au `WHERE` avec des requêtes préparées, et n'accepte que des colonnes de tri autorisées.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :**

10 054 biens actifs (dont 10 000 générés pour le test), 10 mesures par page, serveur PHP local, pagination de 10 lignes.
Temps médians : liste 19 ms, tri par prix 11 ms, recherche « Tana » 16 ms (3 336 résultats), recherche avec filtres 9 ms, page 500 : 26 ms.



## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie non sensible conservée après une erreur (les mots de passe restent vides)
- [x] Protection contre le double envoi (bouton désactivé et jeton CSRF pour les POST)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [ ] Règles de validation de tous les formulaires listées (tableau de départ ci-dessous, compléments à faire)

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | Nom de 2 à 100 caractères; e-mail valide et unique; mot de passe de 8 à 72 octets et confirmation identique | Erreurs sous le champ, valeurs non sensibles conservées; HTTP 422 vérifié avec un formulaire invalide |
| Bien immobilier | Titre, type et statut valides; prix positif; surface facultative mais positive; longueurs maximales pour adresse, ville et description | Erreur sous le champ concerné; saisie réaffichée |
| Commande | Au moins une ligne; biens accessibles et encore valides; quantités positives; changement de statut selon les transitions autorisées | Message de formulaire ou message flash explicite |
| Profil | Nom et e-mail valides; e-mail disponible; mot de passe actuel vérifié, nouveau mot de passe valide et confirmation identique | Erreur sous le champ concerné |
| Suppression / restauration | POST protégé par CSRF; confirmation explicite avant suppression; blocage si un bien figure dans une commande lors d'une demande de suppression définitive | Confirmation avant action et message flash de résultat ou de blocage |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les biens immobiliers et les annonces de location concernés
- [x] La mise à la corbeille renseigne `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et recherches de ces éléments excluent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur (à corriger : actuellement le propriétaire connecté peut supprimer définitivement son propre bien)
- [x] Règle appliquée aux données liées et documentée

**Règle choisie pour les données liées et justification :**

La mise à la corbeille conserve le bien et son historique. Un bien lié à une ligne de commande ne peut pas être supprimé définitivement, afin de garder l'historique et la référence de la commande. Pour un bien non lié à une commande, la suppression définitive efface d'abord son historique de statuts puis le bien, dans une transaction. Point restant : restreindre cette action au rôle administrateur et vérifier le refus pour un compte agent.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] Non implémenté : indicateur remplacé par les biens/annonces ajoutés aujourd'hui | non applicable | — |
| Chiffre d'affaires | [ ] Non implémenté : le tableau affiche des prix demandés, pas des revenus encaissés | non applicable | — |
| Commandes en attente | [ ] Non implémenté dans le tableau de bord | non applicable | — |
| Choix de la période | [x] (7, 30, 90 jours ou 12 mois pour le graphique) | 2026-12-11 | non renseigné |
| Graphique d'évolution adapté à la donnée | [x] (barres comparant les biens et annonces créés) | 2026-12-11 | non renseigné |
| Totaux identiques à ceux des listes | [x] Vérifié pour le total des biens actifs pendant la démonstration | 2026-12-11 | non renseigné |

**Type de graphique choisi et justification :** Graphique en barres côte à côte : il compare simplement le nombre de biens et d’annonces créés sur la période sélectionnée.

Le tableau de bord actuel porte sur l’activité immobilière, pas sur le suivi commercial des commandes. Les trois indicateurs de commandes et le chiffre d’affaires restent donc à réaliser si le périmètre demandé les exige.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN statut = 'disponible' THEN 1 ELSE 0 END) AS disponibles,
    SUM(CASE WHEN statut = 'reserve' THEN 1 ELSE 0 END) AS reserves,
    SUM(CASE WHEN statut = 'vendu' THEN 1 ELSE 0 END) AS vendus,
    COALESCE(SUM(CASE WHEN statut = 'disponible' THEN prix ELSE 0 END), 0) AS valeur_disponible
FROM biens
WHERE deleted_at IS NULL;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail (le nouvel e-mail doit être vérifié)
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Le contrôleur de profil ne lit ni ne met à jour le champ « rôle »
- [ ] Test POST avec un champ `role=admin` ajouté au profil à réaliser

**Résultat du test :** Le parcours de démonstration a changé le mot de passe en saisissant l'ancien; reconnexion avec le nouveau réussie et ancien refusé. Le test d'injection d'un champ `role` dans la requête de profil n'a pas été réalisé.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et plusieurs formulaires (à compléter sur les écrans restants)
- [ ] Retour arrière et rafraîchissement testés sans perte de contexte sur l'ensemble des écrans
- [ ] Message de succès et d'erreur après chaque action (présents sur les parcours testés, couverture complète à vérifier)
- [x] Indicateur de chargement : bouton désactivé et libellé remplacé après soumission sur les formulaires concernés
- [x] État de liste vide avec consigne sur les listes principales
- [x] Les messages indiquent succès/erreur en texte et utilisent les rôles ARIA status/alert
- [x] Les messages de validation sont associés aux champs et ne reposent pas uniquement sur la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** Le parcours HTTP a couvert inscription, connexion, listes et détail de commande, suppression et retour à la liste. Un essai manuel navigateur systématique du bouton précédent et du rafraîchissement n'est pas consigné.

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent et ton des messages)
- [x] Composants cohérents (trois niveaux d'action au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (plus faible ratio consigné : 4,59:1)
- [x] Affichage vérifié sur téléphone dans Firefox à 390 × 844 px
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

Aucun test par une personne extérieure n'a été réalisé; aucun retour n'est inventé. Lors du contrôle interne, le formulaire de connexion a été corrigé pour transmettre le jeton CSRF. Le parcours interne de commande a été vérifié séparément; il ne remplace pas le test utilisateur demandé.

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger (le compte inscrit sert de client dans le modèle actuel)
- [x] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair (HTTP 403)
- [x] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [x] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : `f03e1c0` (Finalize ImmoGest demonstration milestone)**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étapes 4 à 10 | Codex (assistant IA) | Aide à la correction de formulaires et de navigation, à la documentation, aux maquettes et au scénario de démonstration | Scénario HTTP rejoué sur une base temporaire; syntaxe PHP contrôlée; schéma et seed rejoués en mémoire; revue Git | Corrections et documents consignés dans le dépôt; compréhension du code à confirmer par les deux membres |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Lors du premier parcours de suppression, une assertion cherchait le titre supprimé dans toute la page; le flash de succès réaffichait ce titre, même si la ligne avait quitté la liste. Nous avons repéré le faux échec en examinant le tableau séparément, corrigé l’assertion pour vérifier les lignes de liste puis rejoué le scénario complet.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

La suppression logique ajoute une date de suppression sans effacer la ligne. Les listes filtrent les lignes datées; on peut donc restaurer un élément. Si une commande dépend de cet élément, la référence doit rester pour préserver l’historique. À reformuler et valider par les deux membres du binôme.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | durée non relevée | Préparation du jalon final, note de recherche, README, schéma/seed, maquettes; scénario HTTP complet et création du commit `f03e1c0` | Restreindre la suppression définitive à l’admin; compléter les règles de validation de tous les formulaires; faire le test externe et les vérifications navigateur restantes | Aucun blocage technique; test externe et quelques vérifications fonctionnelles restent à planifier |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Produits et catégories (travail indiqué à l’étape 1); tri, recherche et filtres (étape 3). Autres contributions à préciser par le binôme. |
| Membre 2 (ETU 2) | Commandes et lignes de commande (travail indiqué à l’étape 2). Autres contributions à préciser par le binôme. |

---

## Bilan du binôme

**Points réussis :** Le parcours principal inscription → commande → détail fonctionne; les lignes de commande conservent leur prix historique; les filtres/tri sont dans l’URL; les biens supprimés logiquement restent restaurables; les totaux du tableau de bord concordent avec la liste des biens actifs.

**Difficultés principales du projet :** Garder cohérents les schémas d’installation et les données existantes, valider les formulaires côté serveur, et préserver les références d’un bien utilisé dans une commande. Le contrôle de la suppression définitive par rôle reste à achever.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Un formulaire GET transmet des critères visibles dans l’URL; un POST modifie les données et doit être protégé par un jeton CSRF. La route appelle un contrôleur, qui valide les données puis demande au modèle une requête SQL préparée. Une clé étrangère protège les liens entre une commande et ses lignes.

**Points à reprendre avec l'enseignant :** Confirmer le périmètre attendu du tableau de bord de commandes/chiffre d’affaires, la règle de suppression définitive réservée à l’administrateur, et les preuves attendues pour le test utilisateur extérieur.
