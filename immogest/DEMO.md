# Démonstration ImmoGest

## Préparer les comptes

Suivre les instructions du [README](../README.md). Les comptes de démonstration sont déjà vérifiés; promouvoir `jean@gmail.com` en administrateur pour tester les actions admin. Pour le parcours d'inscription, utiliser une adresse neuve puis ouvrir le lien d'essai dans `storage/mail-outbox.log`.

Dans ImmoGest, le compte inscrit est le client associé à ses commandes. Les lignes d'une commande sont des biens appartenant à ce compte.

## Scénario de démonstration

| Étape | Action | Résultat observé |
|---|---|---|
| Inscription et connexion | Envoyer d'abord un formulaire invalide (nom d'un caractère et mot de passe trop court), corriger les champs, valider le lien d'adresse, puis se connecter. | Formulaire invalide : HTTP 422 et erreurs affichées. Inscription corrigée et vérification : HTTP 303. Connexion : HTTP 303. |
| Créer un client | Le compte créé à l'étape précédente est le client utilisé pour les commandes. | Compte créé avec rôle `agent`; accès disponible après vérification de l'adresse. |
| Créer deux biens | Ajouter deux biens appartenant au client de démonstration. | Deux biens ajoutés; un par ligne dans la première commande. |
| Créer une commande | Ajouter les deux biens et leurs quantités puis valider. Créer une seconde commande pour démontrer le tri sur plusieurs résultats. | Première commande : deux lignes et total calculé depuis les prix enregistrés. |
| Filtrer, trier, ouvrir le détail | Rechercher le nom du client, filtrer le statut `Brouillon`, trier le total par ordre croissant puis ouvrir la première commande. | Les deux commandes restent dans le résultat; l'ordre correspond aux totaux et le détail affiche les deux lignes. |
| Vérifier les permissions | Avec le compte agent, ouvrir `/utilisateurs`. | HTTP 403, page « accès refusé ». |
| Supprimer un bien lié | Ouvrir la page de suppression, confirmer la mise à la corbeille, puis consulter la commande. | Confirmation HTTP 200, suppression logique HTTP 303; la ligne de commande et l'historique du bien sont conservés. Le bien est absent de la liste active. |
| Vérifier le tableau de bord | Comparer le total de biens actifs du tableau de bord à la liste sans filtre. | Les totaux concordent; le bien dans la corbeille n'est pas compté. |
| Changer le mot de passe | Saisir le mot de passe actuel, le nouveau et sa confirmation, puis se reconnecter. | Le nouveau mot de passe fonctionne; l'ancien ne correspond plus au compte. |

## Résultat du parcours de référence

Le scénario ci-dessus a été rejoué le 11 décembre 2026 sur une base SQLite temporaire vierge, sans modifier `storage/immogest.sqlite`. Résultat : toutes les assertions HTTP ont réussi; le tableau de bord et la liste comptaient chacun un bien actif après suppression logique.
