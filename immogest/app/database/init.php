<?php
require __DIR__ . '/../models/Database.php';

$pdo = Database::pdo();

$schema = file_get_contents(__DIR__ . '/schema.sql');
if ($schema === false) {
    throw new RuntimeException('Impossible de lire app/database/schema.sql.');
}
$pdo->exec($schema);

// Migration additive pour les bases créées avant la vérification des adresses.
$colonnesUsers = array_column($pdo->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_ASSOC), 'name');
if (!in_array('email_verified_at', $colonnesUsers, true)) {
    $pdo->exec('ALTER TABLE users ADD COLUMN email_verified_at TEXT NULL');
    // Les comptes déjà existants sont considérés comme vérifiés pour préserver leur accès.
    $pdo->exec('UPDATE users SET email_verified_at = CURRENT_TIMESTAMP');
}

$seed = file_get_contents(__DIR__ . '/seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire app/database/seed.sql.');
}
$pdo->exec($seed);

echo "Base à jour : storage/immogest.sqlite\n";
