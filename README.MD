
 http://127.0.0.1:8000


 cd "/home/mahazaka/Bureau/Rojo-S5/Flight/immogest"
php app/database/init.php
php app/database/seed_proprietaires.php
php -S 127.0.0.1:8000 -t public public/index.php
