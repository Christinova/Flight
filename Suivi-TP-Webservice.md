# Suivi — TP Webservices REST avec versions

**Binôme** : ………………………………………………
**Classe / promotion** : ………………………………………………
**Dépôt Git** : ………………………………………………

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait (branche `etape-1-webservice`, tag `v0`, connexion et page vérifiées) | Non mesuré | `e509c87` (`v0`) |
| 1 | Isoler le modèle | Fait (SQL déjà isolé dans `OrderModel`; adaptation au modèle existant) | Non mesuré | Déjà présent dans `v0` (`e509c87`) |
| 2 | Première route API v1 | Fait (liste et détail vérifiés en JSON) | Non mesuré | `e335086` |
| 3 | Codes HTTP et erreurs JSON | Fait (deux réponses 404 JSON vérifiées) | Non mesuré | À renseigner après commit |
| 4 | POST, PUT, DELETE | À faire | — | — |
| 5 | Validation et format d'erreur v1 | À faire | — | — |
| 6 | Pourquoi versionner (exercice) | À faire | — | — |
| 7 | Version 2 | À faire | — | — |
| 8 | Dépréciation de la v1 | À faire | — | — |
| 9 | Documentation | À faire | — | — |
| 10 | Facultatif | À faire | — | — |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 1 — Modèle partagé

```
Le modèle métier existait déjà : `immogest/app/models/OrderModel.php`.
Le contrôleur web appelle `getByUser()`, `findById()`, `create()` et `updateLines()`.
Vérification du code : aucune requête SQL trouvée dans les routes, le contrôleur web des commandes ou ses vues.
Dans `OrderModel`, les valeurs sont transmises avec des requêtes préparées; le tri utilise une liste blanche de colonnes et une direction normalisée. Aucun HTML n'est présent dans le modèle.
Commande : `curl -i -b cookies.txt http://127.0.0.1:8000/commandes` (après connexion).
Réponse : HTTP 200, page Commandes affichée.
Pas de nouvelle classe CommandeModel : la consigne indique de passer à la partie 2 si le SQL est déjà isolé.
La méthode `supprimer()` de l'exemple n'a pas d'équivalent : l'application ne propose pas la suppression des commandes.
```

### Partie 2 — `GET /api/v1/commandes`

```
Connexion de test : HTTP 303.
GET /api/v1/commandes : HTTP 200, Content-Type: application/json.
Corps : JSON valide, tableau de deux commandes.
GET /api/v1/commandes/1 : HTTP 200, Content-Type: application/json.
Corps : JSON valide, objet avec les propriétés de la commande et ses lignes.
```

### Partie 3 — 404 JSON

```
Après connexion (session conservée dans $COOKIE) :
curl -i -b "$COOKIE" http://127.0.0.1:8000/api/v1/commandes/99999
HTTP 404, Content-Type: application/json
{"erreur":"Commande introuvable"}

curl -i http://127.0.0.1:8000/api/v1/inconnu
HTTP 404, Content-Type: application/json
{"erreur":"Route introuvable"}
Les deux corps ont été décodés comme JSON valide.
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)
```

### Partie 5 — Validation (400)

```
(commande + réponse)
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | | |
| 2 | Renommer `date_cmd` en `date_commande` | | |
| 3 | Passer `montant` à un objet `{valeur, devise}` | | |
| 4 | Ajouter le paramètre facultatif `?statut=` | | |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | | |
| 6 | Renvoyer 404 au lieu d'une liste vide | | |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

Un tableau vide `[]`, qui est du JSON valide.

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| 1 | L'exemple `CommandeModel` décrit un CRUD générique différent du modèle métier d'ImmoGest. | Vérifier que les requêtes des commandes étaient déjà centralisées dans `OrderModel`; suivre la consigne de passer à la partie 2 sans créer un second modèle artificiel. |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| 1 | ChatGPT (Codex) | Vérifier si l'extraction du modèle demandée était nécessaire. | Adaptée après correction : le projet utilise déjà `OrderModel`; aucun `CommandeModel` séparé n'a été créé. | Lecture de `OrderController`, `OrderModel`, des routes et des vues; page commandes affichée (HTTP 200). |
| 2 | ChatGPT (Codex) | Ajouter GET JSON v1 pour la liste et le détail des commandes. | Adaptée à l'architecture immogest; l'API réutilise `OrderModel`. | Syntaxe PHP vérifiée; connexion et deux routes v1 vérifiées par curl (303, 200, 200). |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

L'IA a d'abord affirmé que la partie 1 était entièrement faite sans préciser que les méthodes génériques du bloc (notamment `supprimer()`) n'existent pas dans `OrderModel`. Après vérification, le suivi distingue le modèle déjà isolé de ces méthodes d'exemple, que le TP permet d'ignorer quand le SQL est déjà dans un modèle.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…
