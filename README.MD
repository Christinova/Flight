# ImmoGest

Application de gestion immobilière réalisée avec PHP, FlightPHP et SQLite.

## Prérequis

- PHP 8.1 ou plus récent, avec PDO SQLite et `mbstring`
- Composer

## Installation et lancement

Depuis la racine du dépôt :

```sh
cd immogest
composer install
php app/database/init.php
php app/database/seed_proprietaires.php
APP_BASE_URL=http://127.0.0.1:8000 php -S 127.0.0.1:8000 -t public public/index.php
```

Ouvrir ensuite <http://127.0.0.1:8000>. Si un autre port est utilisé, remplacer `8000` dans les deux occurrences de la commande par le même port.

`init.php` crée ou met à jour `storage/immogest.sqlite` à partir de `app/database/schema.sql`, puis charge les références de `app/database/seed.sql`. La base locale et les journaux de courriels sont ignorés par Git.

## Comptes de démonstration

Le script `php app/database/seed_proprietaires.php` ajoute dix comptes agents avec adresse déjà vérifiée. Le mot de passe est indiqué ci-dessous pour chaque compte :

| E-mail | Mot de passe |
|---|---|
| jean@gmail.com | `Jean12345` |
| marie@gmail.com | `Marie12345` |
| paul@gmail.com | `Paul12345` |
| sarah@gmail.com | `Sarah12345` |
| david@gmail.com | `David12345` |
| nina@gmail.com | `Nina12345` |
| kevin@gmail.com | `Kevin12345` |
| lina@gmail.com | `Lina12345` |
| thomas@gmail.com | `Thomas12345` |
| emma@gmail.com | `Emma12345` |

Pour donner le rôle administrateur à un compte de démonstration, lancer depuis `immogest/` :

```sh
php app/database/promouvoir_admin.php jean@gmail.com
```

Les mots de passe ci-dessus sont réservés à une base locale de démonstration.

## E-mails de démonstration

L’application n’envoie pas de courrier sur Internet. Elle écrit les liens préparés dans `immogest/storage/mail-outbox.log`. Après une inscription, une demande de vérification ou une demande de mot de passe oublié, ouvrir ce fichier et suivre le lien correspondant. L’adresse de base des liens provient de `APP_BASE_URL` (valeur par défaut : `http://127.0.0.1:8000`). Les liens de vérification expirent après 24 heures; ceux de réinitialisation après une heure et ne sont utilisables qu’une fois.

## Présentation des fonctions

- **Vérification de l’e-mail** : créer un compte depuis `/inscription`, puis ouvrir le lien « Vérification de l’adresse e-mail » dans la boîte locale. Le compte reste limité jusqu’à la confirmation.
- **Mot de passe oublié** : utiliser `/mot-de-passe-oublie`, récupérer le lien dans la boîte locale, puis choisir un nouveau mot de passe.
- **Journal d’audit** : se connecter avec le compte promu administrateur et ouvrir `/admin/journal`. Une connexion échouée peut servir à générer un événement. Le journal ne contient pas les mots de passe, jetons ou adresses IP.

## Fichiers de référence

- Schéma : `immogest/app/database/schema.sql`
- Données de référence : `immogest/app/database/seed.sql`
- Script d’initialisation et migration : `immogest/app/database/init.php`
- Suivi du projet : `Avancement_binome_niveau3_partie1.md`
