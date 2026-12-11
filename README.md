# ImmoGest

Application de gestion immobilière construite avec PHP, FlightPHP et SQLite. Le code de l'application se trouve dans [`immogest/`](immogest/).

## Prérequis

- PHP 8.1 ou plus récent, avec PDO SQLite et mbstring;
- Composer.

## Installation et lancement

Depuis la racine du dépôt :

```bash
cd immogest
composer install
php app/database/init.php
php app/database/seed_proprietaires.php
php app/database/seed_biens.php
php -S 127.0.0.1:8000 -t public public/index.php
```

Ouvrir ensuite <http://127.0.0.1:8000>. La base locale est créée dans `immogest/storage/immogest.sqlite`. `init.php` applique les migrations et charge les données de référence de `app/database/seed.sql`. `seed_biens.php` ajoute des biens fictifs si la table est vide.

Les liens d'inscription et de réinitialisation sont simulés dans `storage/mail-outbox.log`; ouvrez ce fichier pendant les essais pour récupérer le lien généré.

## Comptes de démonstration

`php app/database/seed_proprietaires.php` crée les comptes suivants avec des mots de passe de test :

| E-mail | Mot de passe |
|---|---|
| jean@gmail.com | Jean12345 |
| marie@gmail.com | Marie12345 |
| paul@gmail.com | Paul12345 |
| sarah@gmail.com | Sarah12345 |
| david@gmail.com | David12345 |
| nina@gmail.com | Nina12345 |
| kevin@gmail.com | Kevin12345 |
| lina@gmail.com | Lina12345 |
| thomas@gmail.com | Thomas12345 |
| emma@gmail.com | Emma12345 |

Ces comptes sont réservés à une base locale de démonstration. Pour promouvoir un compte en administrateur :

```bash
php app/database/promouvoir_admin.php jean@gmail.com
```

Pour présenter l'inscription, créez un autre compte depuis l'écran d'inscription puis consultez `storage/mail-outbox.log` afin de valider son adresse. La personne connectée est le client qui possède ses commandes; le formulaire commande plusieurs de ses biens, jusqu'à trois lignes.

La liste **Commandes** permet de filtrer par numéro, nom de client ou statut, puis de trier par identifiant, client, statut, total ou date. Le scénario complet de présentation est décrit dans [`immogest/DEMO.md`](immogest/DEMO.md).

## Schéma et données d'exemple

- [`immogest/app/database/schema.sql`](immogest/app/database/schema.sql) décrit le schéma SQLite actuel.
- [`immogest/app/database/seed.sql`](immogest/app/database/seed.sql) fournit les types et catégories de référence.
- `app/database/seed_proprietaires.php` crée les comptes de démonstration avec des mots de passe hachés et appelle le seed des annonces de location.
- `app/database/seed_biens.php` ajoute les biens fictifs.

Pour mettre à jour une base existante, utilisez `php app/database/init.php` plutôt que d'exécuter directement le fichier de schéma.

## Maquettes, charte et recherche

- [Charte de design](immogest/DESIGN.md)
- [Maquettes](immogest/maquettes/)
- [Note de recherche et sources](immogest/RECHERCHE.md)
