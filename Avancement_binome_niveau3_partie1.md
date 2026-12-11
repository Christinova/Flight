# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Christinova |
| ETU 1 (numéro étudiant du membre 1) | ETU003992 |
| Membre 2 (user git) | AshNiavo |
| ETU 2 (numéro étudiant du membre 2) | ETU004080 |
| Contexte choisi (gargote, papeterie, autre) | Immobilier |
| Nom du projet | Immogest |
| Adresse du dépôt Git | https://github.com/Christinova/Flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [ ] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [ ] Tri, recherche et filtres fonctionnent côté serveur
- [ ] La suppression logique (`deleted_at`) fonctionne
- [ ] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [ ] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | En cours | 11/12/26 |
| 2 | Vérification de l'adresse e-mail | En cours | 11/12/26 |
| 3 | Journal des actions sensibles | En cours | … |
| 4 | Historique des changements de statut des commandes | Terminé | 11/12/26 |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider) |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider) |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider) |
| Page de saisie du nouveau mot de passe | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider) |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider) |
| Message identique que le compte existe ou non | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider) |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider) |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 1 heure, pour laisser le temps de consulter le message tout en limitant la durée d'exposition d'un lien intercepté.
- Jeton stocké en clair ou haché, avec la raison : seul le SHA-256 du jeton est stocké en base. Le jeton aléatoire de 256 bits est assez imprévisible pour qu'un hachage rapide convienne; la valeur utilisable n'est présente que dans le lien transmis.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé dans `immogest/storage/mail-outbox.log`, ignoré par Git et créé avec des permissions privées. `APP_BASE_URL` permet de régler l'adresse de base; par défaut `http://127.0.0.1:8000`.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton expire après une heure afin de réduire le risque si le lien est découvert tardivement.
Après le premier changement de mot de passe, il est marqué comme utilisé et ne peut plus être accepté.
Les demandes répétées invalident aussi le jeton précédent, afin qu'un seul lien reste actif par compte.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Renvoi possible du lien | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Les annonces et toutes les fonctions du compte sont bloquées tant que l'adresse n'est pas vérifiée, pour éviter l'utilisation d'un compte avec une adresse qui ne lui appartient pas. L'écran de vérification, le renvoi du lien et la déconnexion restent accessibles. Les comptes présents avant l'ajout de cette fonction ainsi que les comptes de démonstration sont marqués vérifiés lors de la migration afin de préserver leur accès.

Le jeton est aléatoire (256 bits), seul son SHA-256 est stocké en base, il expire après 24 heures et ne sert qu'une fois. Le renvoi est limité à cinq demandes par compte sur quinze minutes. L'envoi est simulé dans `immogest/storage/mail-outbox.log`. Lors d'un changement d'adresse depuis le profil, l'ancienne adresse reste enregistrée et utilisable jusqu'à la confirmation de la nouvelle.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma (nom réel : `journal_actions`, déclarée dans `app/database/init.php`) | [x] | 08/12/26 | ETU 1 |
| Connexions échouées enregistrées dans le journal d'audit | [ ] Échec au test : le modèle en instance écrit dans `tentatives_connexion`, mais le contrôleur appelle des méthodes statiques incompatibles; aucun événement n'est envoyé à `journal_actions` | 11/12/26 | test CLI (ETU à confirmer) |
| Suppressions (logiques et définitives) enregistrées | [x] | 08/12/26 | ETU 1 |
| Changements de rôle enregistrés | [ ] Pas de journalisation; à implémenter | — | — |
| Écran `/admin/journal` réservé à l'administrateur | [ ] À faire | — | — |
| Liste paginée avec filtre par action, utilisateur et date | [ ] À faire | — | — |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] Revue du modèle : seuls l'identifiant, l'action, l'identifiant du bien, son titre et la date sont écrits | 11/12/26 | revue à valider par le binôme |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| `bien_supprime` | Garder une trace de la mise à la corbeille et identifier le bien et l'utilisateur concernés. |
| `bien_restaure` | Savoir quand un élément a été restauré et par quel utilisateur. |
| `bien_supprime_definitivement` | Garder une trace d'une suppression irréversible pour faciliter l'audit et le diagnostic. |

Les échecs de connexion ne sont pas encore présents dans `journal_actions`. La table `tentatives_connexion` conserve l'e-mail, l'adresse IP et l'heure pour la limitation des essais; elle ne conserve pas de mot de passe ni de jeton. Test réalisé le 11/12/26 sur une base SQLite en mémoire : l'appel d'instance `enregistrerEchec()` crée une ligne dans `tentatives_connexion` (1 ligne), tandis que `journal_actions` reste vide (0 ligne). Les appels statiques du contrôleur échouent : `compterEchecsRecents()` est indéfinie et `enregistrerEchec()` ne peut pas être appelée statiquement. Le parcours HTTP de connexion échouée n'a donc pas été validé; il faut harmoniser le contrôleur et le modèle, puis le retester.

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] `order_status_history` ajoutée par `app/database/init.php` | 11/12/26 | Prototype assisté IA, ETU à confirmer |
| Enregistrement automatique à chaque changement de statut | [x] Transition et insertion d'historique dans la même transaction | 11/12/26 | Prototype assisté IA, ETU à confirmer |
| Affichage chronologique dans le détail d'une commande | [x] Ordre chronologique, ancien/nouveau statut, date et nom de l'acteur | 11/12/26 | Prototype assisté IA, ETU à confirmer |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] Contrôle dans le modèle et accès à la route réservé à l'administrateur | 11/12/26 | Prototype assisté IA, ETU à confirmer |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| `draft` (brouillon) | `validated` (validée), `cancelled` (annulée) | Administrateur |
| `validated` (validée) | `delivered` (livrée), `cancelled` (annulée) | Administrateur |
| `delivered` (livrée) | Aucune (statut final) | Aucun changement |
| `cancelled` (annulée) | Aucune (statut final) | Aucun changement |

La création d'une commande commence au statut `draft`; le journal enregistre chaque changement ultérieur. Le changement et son entrée d'historique sont atomiques. La route POST est protégée par `AuthMiddleware` et `RoleMiddleware('admin')`; le modèle refuse aussi toute transition absente de la matrice. Le détail affiche les changements du plus ancien au plus récent. Implémentation réalisée; le parcours n'a pas été testé dans le navigateur pendant cette mise à jour.

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | … |
| Jeton de réinitialisation déjà utilisé | Refusé | … |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | … |
| Plusieurs demandes rapprochées | Limite appliquée | … |
| Accès au journal avec un compte non administrateur | Refus (403) | … |
| Changement de statut non autorisé par un utilisateur | Refus | … |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | Assistant IA | Créer la réinitialisation du mot de passe avec jeton expirant et à usage unique | `php -l` et vérification CLI du jeton expiré, de son usage unique, de la limite de demandes et de la boîte simulée; parcours navigateur à valider par le binôme | Le binôme doit relire et expliquer le stockage haché du jeton, la durée d'une heure et la limite de cinq demandes par IP en quinze minutes |
| 2 | Assistant IA | Ajouter la vérification d'adresse à l'inscription et au changement d'e-mail, avec accès limité avant confirmation | `php -l`; scénario CLI dans une copie temporaire : compte non vérifié, jeton valide, expiration, usage unique, conservation de l'ancienne adresse et limite de renvoi; parcours navigateur à valider par le binôme | Le binôme doit relire la migration et le flux, puis vérifier le message dans `storage/mail-outbox.log` et expliquer le hachage du jeton et l'accès limité |
| 3 | Assistant IA | Vérifier l'état du journal et tester les appels de suivi des connexions échouées | Script CLI sur SQLite en mémoire : insertion modèle en instance réussie; appels statiques du contrôleur en échec; aucune donnée écrite dans la base locale | Résultat et défaut d'intégration consignés; l'implémentation doit encore être corrigée puis vérifiée via HTTP |
| 4 | Assistant IA | Ajouter l'historique des changements de statut des commandes, les transitions autorisées et leur affichage dans le détail | Revue statique du modèle, des règles d'accès et des changements; aucun test d'exécution/navigateur lancé | Le binôme doit relire et tester le schéma, l'atomicité de la transition et l'affichage avant remise |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
