<?php
// Usage : php app/database/promouvoir_admin.php email@gmail.com
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../models/Database.php';

$email = strtolower(trim($argv[1] ?? ''));
if ($email === '') {
    fwrite(STDERR, "Usage : php app/database/promouvoir_admin.php email@gmail.com\n");
    exit(1);
}

$stmt = Database::pdo()->prepare("UPDATE users SET role = 'admin' WHERE email = ?");
$stmt->execute([$email]);

echo $stmt->rowCount() === 1
    ? "OK : $email est maintenant admin.\n"
    : "Aucun compte avec cet e-mail.\n";
