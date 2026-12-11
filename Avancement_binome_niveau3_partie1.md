# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Christinova |
| ETU 1 (numéro étudiant du membre 1) | ETU003992 |
| Membre 2 (user git) | ashNiavo |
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
| 3 | Journal des actions sensibles | En cours | 11/12/26 |
| 4 | Historique des changements de statut des commandes | À faire | … |
| 5 | Tests de sécurité de la partie 1 | En cours | 11/12/26 |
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
| Table `audit_log` ajoutée au schéma | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Connexions échouées enregistrées | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Changements de rôle enregistrés | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par le binôme) |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| `connexion_echouee` | Repérer les tentatives d'accès non réussies sans stocker l'adresse, l'IP ou le mot de passe saisis. |
| `bien_supprime_logiquement` | Tracer la mise à la corbeille d'un bien. |
| `bien_supprime_definitivement` | Garder la trace d'un effacement irréversible. |
| `bien_restaure` | Tracer la restauration d'un bien depuis la corbeille. |
| `produit_supprime_logiquement` | Tracer la mise à la corbeille d'une annonce. |
| `role_modifie` | Identifier le compte dont le rôle a changé et conserver les valeurs avant/après. |

Le journal ne contient que l'identifiant utilisateur associé, le code d'action, le type et l'identifiant de l'élément concerné, les rôles avant/après et la date. L'écran récupère le nom depuis la table des utilisateurs; il n'est pas dupliqué dans le journal. Aucun mot de passe, jeton, e-mail, IP ou champ de texte libre n'y est stocké.

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [ ] | … | … |
| Enregistrement automatique à chaque changement de statut | [ ] | … | … |
| Affichage chronologique dans le détail d'une commande | [ ] | … | … |
| Transitions de statut autorisées définies et contrôlées côté serveur | [ ] | … | … |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| … | … | … |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Réussi en CLI : le modèle invalide le jeton expiré; l’écran affiche un message indiquant qu’il est invalide, expiré ou déjà utilisé. |
| Jeton de réinitialisation déjà utilisé | Refusé | Réussi en CLI : le second emploi du même jeton est refusé. |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Réussi en CLI : le texte affiché est identique pour un compte existant et inexistant. |
| Plusieurs demandes rapprochées | Limite appliquée | Réussi en CLI : cinq demandes par IP sont acceptées sur quinze minutes; la sixième est refusée. |
| Accès au journal avec un compte non administrateur | Refus (403) | Réussi par vérification CLI du middleware et de la route : un rôle `agent` reçoit 403. |
| Changement de statut non autorisé par un utilisateur | Refus | Réussi par vérification CLI du middleware et de la route : un rôle `agent` est bloqué avant l’action réservée à `admin`. |

**Autres tests réalisés :** Scénarios exécutés sur une copie temporaire de la base SQLite; aucun compte ni jeton de la base de développement n’a été utilisé. Vérification `php -l` des fichiers modifiés et `git diff --check`. Les parcours HTTP dans le navigateur restent à vérifier par le binôme.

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
| 3 | Assistant IA | Ajouter un journal d'audit des connexions échouées, suppressions et changements de rôle, puis un écran admin filtrable | `php -l`; scénario CLI dans une copie temporaire pour les événements, les filtres utilisateur/date et l'absence de colonnes sensibles; parcours navigateur à vérifier par le binôme | Le binôme doit relire la liste blanche des actions et vérifier que seules les actions déclarées sont écrites, sans mot de passe, jeton, e-mail ni IP |
| 5 | Assistant IA | Exécuter les tests de sécurité de la partie 1 et réparer les actions de réinitialisation absentes des routes | Scénarios CLI sur copie temporaire : expiration, usage unique, message uniforme, limitation par IP; middleware agent vérifié pour le journal et le statut; syntaxe PHP et diff propres | Parcours HTTP/navigateur à faire par le binôme; comparer les résultats après intégration sur sa machine |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/26 | Non chronométrée | Finalisation des étapes 1 à 6; vérifications des parcours de réinitialisation, de vérification d'e-mail et du journal dans Firefox sur une base temporaire; fusion dans `main` et création du tag `Niveau3-etape6`. | Relecture du code et explication des choix par les deux membres; tester dans le navigateur le parcours complet des commandes et confirmer la répartition réelle des contributions. | Aucun blocage actif; les conflits de fusion ont été résolus. |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU003992) | Prototype et intégration des étapes 1 à 3 (réinitialisation, vérification e-mail et journal), puis participation à l'intégration de l'historique des statuts et à la préparation du jalon; code assisté par IA, à relire et expliquer par le binôme. |
| Membre 2 (ETU004080) | Relecture et validation fonctionnelle du code et des démonstrations à réaliser avec le binôme; les contributions déjà effectuées sont à préciser par le membre pour que la répartition reflète le travail réel. |

---

## Bilan de la partie 1

**Points réussis :** Les liens de réinitialisation et de vérification sont temporaires et à usage unique; les e-mails sont simulés dans une boîte locale. Les accès non vérifiés et les actions réservées à l'administrateur sont contrôlés. Les connexions échouées sont visibles dans le journal sans y enregistrer les mots de passe, jetons ou adresses IP. Les transitions de statut sont vérifiées côté serveur et leur historique est enregistré. Le schéma, les données de référence, le README et le jalon Git sont présents; les trois fonctions principales ont été parcourues dans Firefox sur une base temporaire.

**Difficultés principales :** L'intégration entre `dev` et `main` a produit plusieurs conflits qu'il a fallu résoudre en conservant les changements des deux branches. L'envoi d'e-mail réel n'est pas configuré : la démonstration dépend de la boîte locale. Le parcours de l'historique des statuts de commande reste à valider dans le navigateur par le binôme.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** Nous avons compris qu'un lien de réinitialisation ou de vérification est un secret temporaire : la base ne garde que son empreinte, il expire et ne peut servir qu'une fois. Nous avons aussi compris qu'une vérification d'accès dans l'interface ne suffit pas : le serveur doit contrôler le rôle et les transitions à chaque action. Enfin, un journal utile doit permettre de retracer les actions sans recopier des secrets ou des données personnelles inutiles.

**Points à reprendre avec l'enseignant :** Confirmer que les transitions et rôles retenus pour les commandes correspondent aux attentes du projet. Revoir la durée de conservation des tentatives de connexion qui servent à limiter les essais, car elles contiennent des adresses e-mail et IP distinctement du journal d'audit. Valider aussi la démonstration complète de l'historique des statuts dans le navigateur.
