
 http://127.0.0.1:8000


 cd "/home/mahazaka/Bureau/Rojo-S5/Flight/immogest"
composer install
php app/database/init.php
php app/database/seed_proprietaires.php
php -S 127.0.0.1:8000 -t public public/index.php

Après inscription, le compte reste limité jusqu'à la vérification de l'adresse. L'envoi des e-mails est simulé : ouvre `storage/mail-outbox.log` pour récupérer le lien de vérification ou de réinitialisation. Le lien de vérification expire après 24 heures. Les changements de schéma existants sont appliqués par `php app/database/init.php`.

Les commandes utilisent les biens comme lignes. Après la fusion, lance `php app/database/init.php` pour créer leurs tables. Les dépendances PHP sont décrites dans `immogest/composer.json` et peuvent être réinstallées avec `composer install`.
