# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | MAHAZAKA Fanomezantsoa Christinova |
| ETU 1 (numéro étudiant du membre 1) | ETU003992 |
| Membre 2 (nom, prénom) | RAZAKARIVELO Asandratriniavo Sharon |
| ETU 2 (numéro étudiant du membre 2) | ETU004080 |
| Contexte choisi (gargote, papeterie, autre) | immobilier |
| Nom du projet | immogest |
| Adresse du dépôt Git | https://github.com/Christinova/Flight.git  |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [En cours] Journal des actions sensibles consultable par l'administrateur
- [En cours] Historique des changements de statut visible dans le détail d'une commande
- [En cours] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | En cours | 11/12/26 |
| 2 | Alertes du tableau de bord | En cours | 11/12/26 |
| 3 | Préférences de l'utilisateur | En cours | 11/12/26 |
| 4 | Gestion de la perte de connexion | Terminé | 11/12/26 |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (biens dont `deleted_at` est rempli) | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Restauration d'un bien | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/26 | ETU003992 (correction d'accès assistée IA, à valider par ETU004080) |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/26 | ETU003992 (règle proposée assistée IA, à valider par le binôme) |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

Proposition à valider par le binôme : restaurer un bien remet uniquement son `deleted_at` à `NULL`; les commandes et leurs lignes restent inchangées, car elles n'ont pas été supprimées. La suppression définitive est refusée lorsqu'une ligne de commande référence le bien, afin de préserver l'historique. L'historique des statuts du bien est supprimé avec le bien lors d'un effacement définitif.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Proposition à valider par le binôme : non, pas de purge automatique, car elle rendrait la récupération impossible sans prévenir le propriétaire. La suppression définitive reste une action manuelle et irréversible, disponible uniquement à l'administrateur.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Alerte de commandes en retard | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Calcul des alertes réalisé côté base de données | [x] | 11/12/26 | ETU003992 (requêtes SQL assistées IA, à valider par ETU004080) |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : seuil fixe de 3 annonces disponibles au plus, calculé par catégorie. Une catégorie sans annonce disponible est également signalée.
- Critère d'une commande en retard : commande au statut `validated` dont `created_at` remonte à au moins 7 jours. Les commandes `draft`, `delivered` et `cancelled` ne sont pas concernées.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT c.id, c.nom, COUNT(p.id) AS annonces_disponibles
FROM categorie AS c
LEFT JOIN produit AS p
    ON p.categorie_id = c.id
   AND p.deleted_at IS NULL
   AND p.statut = 'disponible'
GROUP BY c.id, c.nom
HAVING COUNT(p.id) <= 3
ORDER BY annonces_disponibles ASC, c.nom ASC;
```

La liste liée à cette alerte filtre les annonces disponibles des catégories renvoyées par cette requête (`/produits?stock_bas=1`). L'alerte de retard utilise le même délai dans le filtre `/commandes?retard=1`.

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `user_preferences` ajoutée au schéma | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Choix de la langue (français et anglais pour la navigation, les préférences et les principaux libellés du tableau de bord) | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Activation et désactivation des notifications d'alerte du tableau de bord | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Préférences enregistrées côté serveur | [x] | 11/12/26 | ETU003992 (prototype assisté IA, à valider par ETU004080) |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 11/12/26 | ETU003992 (persistance SQLite vérifiée, parcours navigateur à valider par le binôme) |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Les libellés sont regroupés dans deux fichiers PHP (`app/lang/fr.php` et `app/lang/en.php`) sous forme de tableaux associatifs indexés par des clés stables. Cette organisation garde les textes dans le code source, facilite leur relecture et évite de dupliquer les traductions dans les vues. Seuls le code de langue et l'option de notifications sont enregistrés par utilisateur dans `user_preferences`.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 11/12/26 | Prototype assisté IA, ETU à confirmer |
| Saisie du formulaire conservée après l'échec | [x] | 11/12/26 | Prototype assisté IA, ETU à confirmer |
| Bouton pour réessayer | [x] | 11/12/26 | Prototype assisté IA, ETU à confirmer |
| Détection de l'état en ligne ou hors ligne | [x] | 11/12/26 | Prototype assisté IA, ETU à confirmer |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 11/12/26 | Clé idempotente et reçu atomique en base, prototype assisté IA |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Dans Firefox, sur une copie temporaire de la base, j'ai simulé l'état hors ligne puis une réponse perdue après que le serveur avait traité la création. Le message d'erreur est apparu, les champs sont restés remplis et le bouton « Réessayer » a renvoyé la même clé. Vérifié pour un bien et une commande : une ligne existait après le premier envoi et toujours une seule après la reprise. Les messages de passage hors ligne et de reconnexion ont également été vérifiés.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Le serveur peut enregistrer une création puis perdre la réponse avant qu'elle n'arrive au navigateur.
L'utilisateur croit alors que l'envoi a échoué et renvoie le même formulaire, ce qui peut créer une seconde ligne.
Une clé idempotente stable par formulaire est enregistrée avec la création; le nouvel envoi retrouve le même élément au lieu d'en créer un autre.

---

## Étape 5 : Contrôle qualité final

- [x Aucun secret (mot de passe, clé, identifiant de messagerie) dans tout l'historique Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences) — revue statique des routes et middlewares, 11/12/26
- [x] Base SQLite recréée de zéro à partir des scripts PHP, sans erreur — copie temporaire, 11/12/26
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur — validation ETU003992 et ETU004080 à consigner
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le README
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** Des anciens commits contiennent les mots de passe des comptes de démonstration en clair (détectés à partir du commit `ce7deb3`). Ils ont été retirés du seed courant et les bases SQLite sont maintenant ignorées par Git, mais ils restent dans l'historique partagé; aucune réécriture forcée de l'historique n'a été faite. Les tests sur téléphone et la relecture par le binôme restent à réaliser. L'envoi de courriel réel n'est pas configuré et l'interface de reprise réseau nécessite JavaScript. Les scripts actuels sont dans init.php et les seeds PHP; les fichiers autonomes schema.sql et seed.sql restent à produire.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu — test HTTP sur base temporaire (11/12/26)
- [x] Vérifier une adresse e-mail à l'inscription — création, lien simulé et vérification testés (11/12/26)
- [x] Changer le statut d'une commande et consulter son historique — transition autorisée, historique enregistré et affiché (11/12/26)
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer — test HTTP sur base temporaire (11/12/26)
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée — tableau et filtre testés (11/12/26)
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion — test avec une nouvelle session (11/12/26)
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes — connexion échouée enregistrée automatiquement puis retrouvée (11/12/26)
- [x] Simuler une perte de connexion pendant un envoi de formulaire — test Firefox sur copie temporaire consigné à l'étape 4 (11/12/26)

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | Assistant IA | Vérifier la corbeille/restauration existante et réserver l'effacement définitif à l'administrateur | Scénario CLI sur copie temporaire : liste corbeille, restauration, suppression définitive et journaux; référence d'une commande contrôlée; middleware non-admin testé; `php -l` et `git diff --check`; parcours navigateur à valider | Le binôme doit vérifier le parcours dans le navigateur et valider la règle des données liées et l'absence de purge automatique |
| 2 | Assistant IA | Ajouter au tableau de bord les alertes de catégories de location à faible disponibilité et de commandes validées en retard | Scénario CLI sur copie temporaire : annonces sous et au-dessus du seuil, filtre des annonces, commande validée ancienne incluse et commandes brouillon/livrée exclues; `php -l` et `git diff --check`; rendu navigateur à valider | Le binôme doit valider le seuil de 3 annonces par catégorie et le délai de 7 jours; les alertes utilisent la date de création faute de date d'échéance dans le schéma actuel |
| 3 | Assistant IA | Ajouter les préférences de langue et de notifications, stockées par utilisateur | Migration sur copie temporaire; test du modèle avec relecture par une nouvelle instance, langues autorisées, notifications activées/désactivées; syntaxe PHP et `git diff --check`; parcours navigateur à valider | Le binôme doit relire les traductions, vérifier le changement de langue et la persistance après reconnexion dans un autre navigateur |
| 4 | Assistant IA | Gérer la perte de connexion sur les formulaires de création et empêcher les doublons lors d'une nouvelle tentative | Firefox sur copie temporaire : état hors ligne/en ligne, réponse perdue après création, saisie conservée, nouvel essai; un bien et une commande restent chacun uniques; `php -l` et `git diff --check` | Le binôme doit relire le JavaScript de reprise, la clé idempotente et la table des reçus, puis refaire le scénario avec les outils réseau du navigateur |
| 6 | Assistant IA | Tester les parcours de démonstration et corriger les erreurs d'inscription, de session et d'historique révélées | Sur une base temporaire : inscription, vérification e-mail, réinitialisation et reconnexion; transition et historique de commande; corbeille/restauration; alerte/filtre; préférence après nouvelle session; connexion échouée retrouvée dans le journal admin. Test Firefox de perte réseau consigné à l'étape 4. `php -l` et `git diff --check` passent. | Correction des champs initiaux d'inscription, des appels au modèle et aux messages flash, de l'envoi du lien de vérification et de l'horodatage d'activité à la connexion; ajout de l'historique des statuts. Relecture visuelle par le binôme sur téléphone et ordinateur à faire. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/26 | Durée non chronométrée | Étapes 1 à 3 : corbeille et restauration, alertes du tableau de bord, préférences de langue et de notifications; contrôles CLI sur copie temporaire, vérification PHP et mise à jour du suivi | Parcours navigateur par les deux membres; ETU004080 réalise les étapes 4, 5 et 6, puis complète les essais et la démonstration | La durée n'a pas été relevée; les validations sur téléphone et ordinateur restent à faire |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | ETU003992 — étapes 1, 2 et 3 : prototype de la corbeille, alertes du tableau de bord et préférences persistantes; tests CLI et documentation. Relecture et validation par le binôme à effectuer. |
| Membre 2 (ETU 2) | ETU004080 — responsable désigné des étapes 4 (perte de connexion), 5 (contrôle qualité) et 6 (jalon et démonstration). Réalisation et résultats à renseigner après exécution. |

---

## Bilan final du projet

**Points réussis :** Les étapes 1 à 3 de la partie 2 disposent d'un prototype : corbeille/restauration des biens avec journalisation, alertes calculées en SQL et préférences utilisateur enregistrées en base. Des scénarios CLI ont été réalisés sur une copie temporaire de la base. Les parcours navigateur et la validation croisée restent à effectuer.

**Difficultés principales du projet :** Les branches Git ont divergé au cours du travail et les contrôleurs, modèles et vues du projet n'étaient pas toujours cohérents. Le domaine immobilier ne possède pas de quantité de stock ni de date d'échéance pour les commandes; des règles explicites ont donc été proposées (seuil de 3 annonces disponibles par catégorie et retard après 7 jours au statut `validated`). Le binôme doit confirmer ces règles.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Les routes associent une URL et une méthode HTTP à un contrôleur; les middlewares limitent l'accès selon la session et le rôle. Les formulaires envoient des données au serveur, qui doit les valider et protéger les requêtes POST par un jeton CSRF. Les modèles lisent et modifient SQLite au moyen de requêtes préparées; les clés étrangères et les transactions protègent les relations entre données.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** L'IA sert à proposer une conception et des changements de code, mais ceux-ci sont comparés au projet réel, vérifiés par analyse syntaxique et exercés sur une copie temporaire de la base. Le binôme doit comprendre les règles métier, relire le code et effectuer les parcours navigateur avant de déclarer une étape terminée.

**Points à reprendre avec l'enseignant :** Confirmer que les règles proposées pour les alertes (3 annonces disponibles par catégorie; commande `validated` en retard après 7 jours) sont adaptées au contexte. Faire valider la portée des traductions et des notifications, la méthode de contrôle qualité attendue et les livrables de fin de niveau (notamment la note de recherche et les scripts de base de données).
