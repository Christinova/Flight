# ImmoGest

Application de gestion immobilière avec PHP, FlightPHP et SQLite.

## Prérequis

- PHP 8.1 ou plus récent, avec PDO SQLite et mbstring
- Composer

## Installation et lancement

Depuis la racine du dépôt :

```sh
cd immogest
composer install
php app/database/init.php
```

Pour créer les comptes et annonces de démonstration, saisir un mot de passe local sans l'inscrire dans le dépôt :

```sh
read -r -s -p 'Mot de passe de démonstration (8 à 72 caractères) : ' IMMOGEST_DEMO_PASSWORD
printf '\n'
export IMMOGEST_DEMO_PASSWORD
php app/database/seed_proprietaires.php
unset IMMOGEST_DEMO_PASSWORD
php app/database/seed_biens.php
```

Les dix comptes agents ci-dessous partagent le mot de passe saisi. Sur une base déjà remplie, le seed n'écrase pas les mots de passe existants. Pour repartir de zéro, sauvegarder les données à conserver, supprimer la base locale ignorée par Git, puis relancer init.php et les seeds.

| E-mail de démonstration |
|---|
| jean@gmail.com |
| marie@gmail.com |
| paul@gmail.com |
| sarah@gmail.com |
| david@gmail.com |
| nina@gmail.com |
| kevin@gmail.com |
| lina@gmail.com |
| thomas@gmail.com |
| emma@gmail.com |

Pour promouvoir un compte en administrateur, depuis immogest/ :

```sh
php app/database/promouvoir_admin.php jean@gmail.com
```

Lancer ensuite le serveur local :

```sh
APP_BASE_URL=http://127.0.0.1:8000 php -S 127.0.0.1:8000 -t public public/index.php
```

Ouvrir <http://127.0.0.1:8000>. Si un autre port est choisi, utiliser le même dans APP_BASE_URL et l'adresse du serveur.

La structure et les migrations sont actuellement définies dans app/database/init.php; les données de démonstration sont générées par les scripts PHP de app/database/. Les fichiers SQLite locaux et la boîte de courriels simulée sont ignorés par Git.

## Courriels

L'application n'envoie pas de courriel réel. Les liens de vérification et de réinitialisation sont écrits dans immogest/storage/mail-outbox.log. Les liens de vérification expirent après 24 heures; les liens de réinitialisation après une heure et après un seul usage.

## Fonctions non terminées et limites connues

- Envoi de courriels réel : non configuré; utiliser la boîte locale pour la démonstration.
- Relecture des parcours sur téléphone et ordinateur par les deux membres : à faire et à consigner dans le suivi.
- Parcours complet de l'historique des statuts de commande dans le navigateur : à valider par le binôme.
- La conservation de la saisie et le bouton de nouvel essai lors d'une panne réseau nécessitent JavaScript; sans JavaScript, le formulaire garde son comportement HTML normal.
- Le dépôt utilise encore init.php et des seeds PHP plutôt que des fichiers autonomes schema.sql et seed.sql.

## Fichiers utiles

- Initialisation et migrations : immogest/app/database/init.php
- Comptes et annonces de démonstration : immogest/app/database/seed_proprietaires.php, immogest/app/database/seed_biens.php
- Suivi des parties 1 et 2 : Avancement_binome_niveau3_partie1.md, Avancement_binome_niveau3_partie2.md
