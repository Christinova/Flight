# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Christinova |
| ETU 1 (numéro étudiant du membre 1) | ETU003992 |
| Membre 2 (nom, prénom) | Ashniavo  |
| ETU 2 (numéro étudiant du membre 2) | ETU004080 |
| Contexte choisi (gargote, papeterie, autre) | Mobilier |
| Nom du projet | Flight |
| Adresse du dépôt Git |https://github.com/Christinova/Flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | En cours | Terminé |
| 2 | Environnement installé | En cours | … |
| 3 | Premier « Hello » avec Flight | Terminé | 2026-12-07 |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | … |
| 5 | Modèle de données et base SQLite | En cours | … |
| 6 | Première entité de bout en bout (clients) | En cours | … |
| 7 | Authentification et rôles | Terminé | 2026-12-08 |
| 8 | Maquettes et retours visuels | En cours | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** ETU 1 a créé le dépôt GitHub et le premier commit « Structure-projet » (2026-12-07). ETU 2 a ajouté le README initial, travaillé sur la branche `Sharon-etape3` et fusionné avec `main`.

**Difficultés rencontrées :** les historiques des deux membres ont divergé au démarrage (fusions de `main` nécessaires). Le dossier `vendor/` et la base SQLite ont été ajoutés au dépôt avant qu'un `.gitignore` existe (à retirer du suivi avec `git rm --cached`).

---

## Étape 2 : Environnement

- [x] PHP installé (version :PHP 8.3.6 )
- [x] Composer installé (version : Composer version 2.7.1)
- [x] Extension pdo_sqlite présente (vérifiée avec php -m)
- [x] Environnement identique ou comparable chez les deux membres
**Difficultés rencontrées et solutions trouvées :**

- Erreur 500 après le renommage du dossier du projet : l'ancien serveur `php -S` tournait encore sur le port 8000. Solution : libérer le port avec `fuser -k 8000/tcp`, puis relancer le serveur depuis le bon dossier.
- Message « Not found » : `index.php` était à la racine du projet alors que le serveur sert le dossier `public/`. Solution : le déplacer dans `public/` et charger l'autoload avec `__DIR__ . '/../vendor/autoload.php'`.
- Fichiers tronqués ou manquants après le collage de longs blocs de commandes dans le terminal (CSS incomplet, classes introuvables). Solution : créer un fichier à la fois et contrôler chacun avec `php -l`.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / ~~squelette~~ (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

1. Le navigateur envoie une requête (par exemple `GET /biens?statut=vendu`) au serveur PHP lancé avec `php -S localhost:8000 -t public`, qui exécute `public/index.php`, le seul point d'entrée du projet.
2. Flight compare la méthode et l'adresse aux routes déclarées, exécute les middlewares de la route (connexion, rôle), puis appelle le contrôleur, qui valide les paramètres et interroge SQLite par l'intermédiaire du modèle (PDO).
3. Le contrôleur affiche une vue PHP à l'intérieur de la page commune (en-tête, messages, pied de page) et le serveur renvoie la réponse HTML avec son code HTTP (200, 303, 403, 404…).

---

## Étape 4 : Cahier des charges et note de recherche

- [ ] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées
Pourrais tu crées 
**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir l'accueil, s'inscrire, se connecter | Oui | Oui (rôle `agent`) | Rôle non retenu | Oui |
| Voir son profil | Non | Oui | — | Oui |
| Voir la liste des biens (recherche, tri, filtres, pagination) | Non | Oui, ses biens seulement | — | Oui, tous les biens |
| Voir la liste des utilisateurs | Non | Non | — | Oui |
| Passer un compte en administrateur | Non | Non | — | Oui, par script en ligne de commande (jamais depuis un formulaire) |
| Ajouter un bien (prévu) | Non | Oui | — | Oui |
| Modifier ou supprimer un bien (prévu) | Non | Oui, ses biens seulement | — | Oui, ses biens seulement |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Pourquoi ne jamais stocker un mot de passe en clair ? | Si la base fuit (sauvegarde, faille, accès interne), tous les comptes sont exposés, et comme beaucoup de gens réutilisent leur mot de passe, d'autres sites aussi. On stocke donc une empreinte avec `password_hash` (le sel est intégré) et on vérifie avec `password_verify` : le mot de passe d'origine ne peut pas être retrouvé. Dans le projet, la valeur en base commence par `$2y$`. | Cours « Les besoins fondamentaux d'une application » (ITUniversity), besoin 1 ; test sur la base du projet |
| Masquer un bouton suffit-il à protéger une action ? | Non. L'interface n'est qu'un confort : n'importe qui peut taper l'adresse ou envoyer une requête sans passer par le navigateur. Le contrôle doit être fait côté serveur, sur chaque route : `AuthMiddleware` (connecté) puis `RoleMiddleware('admin')`. Test : un agent qui tape `/utilisateurs` reçoit une erreur 403 alors qu'aucun lien n'existe dans son menu. | Cours (besoin 2) ; test avec `curl` |
| Que voit un visiteur qui tape une adresse inexistante ? | Une vraie page 404 dans la mise en page du site (menu et lien « Retour à l'accueil »), avec le code HTTP 404, et non une page blanche ou un texte brut. Elle est déclarée avec `Flight::map('notFound', …)`. | Cours (besoin 3) ; test avec `curl` |
| Que se passe-t-il avec 100 000 lignes à afficher ? | Tout charger d'un coup ralentit ou bloque la page. Le projet pagine en SQL (`LIMIT` et `OFFSET`, 10 biens par page) et fait aussi le tri et les filtres en SQL, pour qu'ils portent sur tous les biens et pas seulement sur la page affichée. La colonne de tri est choisie dans une liste blanche, jamais prise telle quelle dans l'adresse. | Cours (besoin 4) ; tests avec 90 biens de démonstration |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ ] Fichier `schema.sql` écrit
- [ ] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

- `users` : identifiant auto-incrémenté, `email` unique, `mot_de_passe` haché, `role` (`agent` par défaut, `admin` donné seulement par script), `actif` (permet de désactiver un compte sans le supprimer).
- `types_bien` : Appartement, Maison, Terrain, Local commercial ; `nom` unique, valeurs insérées par le script.
- `biens` : entité principale (équivalent des « clients » du modèle de fiche). Clés étrangères obligatoires `user_id` (propriétaire, utilisé pour limiter l'accès) et `type_id`. Statut `disponible`, `reserve` ou `vendu`, contrôlé par l'application. Suppression logique prévue grâce à `deleted_at` ; `created_at` et `updated_at` pour la traçabilité.
- `tentatives_connexion` : e-mail, adresse IP et date de chaque échec, pour limiter les essais (5 échecs en 15 minutes).
- `journal` : trace des actions (utilisateur, action, détails, date), prévue pour la suite.

Le script `init.php` peut être relancé sans danger (`CREATE TABLE IF NOT EXISTS`) et `seed_biens.php` crée des biens de démonstration.

**Difficultés rencontrées :** la base SQLite versionnée n'était plus synchronisée avec `init.php` (tables en trop, colonne `description` absente). La base doit toujours pouvoir être recréée par les scripts (`init.php` puis `seed_biens.php`), ce que nous avons vérifié sur une base neuve.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 2026-12-08 | ETU 2 |
| Pagination | [x] | 2026-12-08 | ETU 2 |
| Détail | [ x] | 2026-12-08 | ETU 1 |
| Page 404 pour un identifiant inexistant | [ ] | EN COURS | ETU 1|
| Formulaire de création avec validation côté serveur |[ ] | EN COURS | ETU 1 |
| Modification | [ x] | EN COURS | ETU 1 |
| Suppression avec confirmation | [ x] | EN COURS | ETU 1 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

- L'entité est le bien immobilier (équivalent des « clients »). Le code est séparé en modèle (`BienModel`, requêtes SQL préparées), contrôleur (`BienController`) et vue (`biens.php`).
- Le contrôleur nettoie tous les paramètres de l'adresse : `tri` et `sens` par liste blanche, `type` et `page` convertis en entiers, tableaux ignorés. Un paramètre invalide n'est jamais envoyé à la base ; il est ignoré et l'utilisateur voit un avertissement.
- Un agent ne voit que ses biens (filtre `user_id`), l'administrateur voit tous les biens.
- La recherche (titre, ville, adresse) traite les caractères `%` et `_` comme du texte normal. Tri, filtres et pagination sont faits en SQL (10 biens par page) ; les critères sont dans l'adresse, donc conservés au retour arrière.
- Deux messages distincts pour une liste vide : « aucun bien » et « aucun résultat ». Le statut s'affiche en toutes lettres dans un badge, pas seulement en couleur. Les textes affichés sont échappés (protection contre l'injection de code dans la page).

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 2026-12-08 | ETU 2 |
| Connexion avec mot de passe haché | [x] | 2026-12-08 | ETU 2 |
| Déconnexion | [x] | 2026-12-08 | ETU 2 |
| Protection des pages selon le rôle | [x] | 2026-12-08 | ETU 2 |
| Contrôle des droits sur chaque route | [x] | 2026-12-08 | ETU 2 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Tests faits avec `curl` sur une copie de la base, tous conformes :

- Un visiteur qui ouvre `/biens`, `/profil` ou `/utilisateurs` est redirigé vers `/connexion` (code 303).
- Un agent connecté qui tape `/utilisateurs` à la main reçoit une erreur 403, alors qu'aucun lien n'existe dans son menu.
- Un champ `role=admin` ajouté au formulaire d'inscription est ignoré : le compte reste `agent`.
- Un compte promu administrateur par script accède à `/utilisateurs` sans se reconnecter.
- Après 5 échecs de connexion, les essais suivants sont bloqués ; le message d'échec est le même pour un e-mail inconnu et un mauvais mot de passe.
- La déconnexion par une adresse tapée (GET) répond 405 ; elle n'est possible que par formulaire (POST).

Le test « changer l'identifiant dans l'adresse » (accéder au bien d'un autre agent) sera fait avec la page de détail.

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** couleur principale bleu foncé `#1e2a78` sur fond gris clair `#f3f4f6`, police système (`system-ui`). Composants : barre de navigation qui change selon le rôle, boutons, formulaires avec libellés, messages (succès, erreur, avertissement), badges de statut (texte et couleur), tableau à défilement horizontal, pagination, états « liste vide ». Retour après action : message affiché une seule fois et bouton désactivé à l'envoi d'un formulaire pour éviter le double envoi.

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-07 | … | Création du dépôt GitHub, structure initiale du projet, fiche d'avancement | Environnement, base de données, authentification | Historiques Git divergents |
| 2026-12-08 | … | README initial ; connexion PDO et création des tables ; mise en page commune et messages ; inscription, connexion, déconnexion avec mot de passe haché et limite de tentatives ; rôles, middlewares, page 403, liste des utilisateurs, profil ; liste des biens (recherche, tri, filtres, pagination) ; page 404, expiration de session, saisie conservée après erreur, protection contre le double envoi | Détail, création, modification et suppression d'un bien ; schéma, `schema.sql` et `seed.sql` ; `.gitignore` | Port 8000 déjà utilisé, fichiers corrompus par le collage dans le terminal, base non synchronisée avec `init.php` |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Création du dépôt GitHub, structure initiale du projet, fiche d'avancement |
| Membre 2 | README initial, connexion SQLite et création des tables, authentification, rôles et middlewares, liste des biens |

---

## Bilan du binôme

Points réussis : une authentification sécurisée (mots de passe hachés, limite de tentatives, session protégée) et des droits contrôlés côté serveur ; une liste paginée avec recherche, tri et filtres ; des tests concrets faits avec `curl` plutôt que des vérifications à l'œil.

Difficultés principales du projet : travailler à deux avec Git (historiques divergents, fichiers qui n'auraient pas dû être versionnés), garder la base SQLite synchronisée avec les scripts, comprendre qu'une redirection dans un middleware doit être suivie d'un arrêt, et les fichiers corrompus par le collage de longs blocs dans le terminal.

Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) : une route associe une méthode HTTP et une adresse (la déconnexion n'accepte que POST) ; les données envoyées par le navigateur ne sont jamais fiables et doivent être validées côté serveur ; le rôle ne vient jamais du client ; l'accès à la base passe par des requêtes préparées, avec pagination en SQL et colonne de tri choisie dans une liste blanche ; une session demande un cookie protégé, un nouvel identifiant à la connexion et une expiration.

Points à reprendre avec l'enseignant : valider le contexte (gestion immobilière) et l'entité principale (les biens à la place des « clients »), le choix de deux rôles au lieu de quatre, l'usage de scripts PHP (`init.php`, `seed_biens.php`) à la place de `schema.sql` et `seed.sql`, et la règle du pré-remplissage `@gmail.com` (simple valeur par défaut modifiable ou adresse imposée).