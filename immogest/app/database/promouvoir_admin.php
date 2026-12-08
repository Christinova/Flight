<?php

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Ce script doit être exécuté en ligne de commande.\n");
    exit(1);
}

require_once __DIR__ . '/../models/Database.php';

$email = strtolower(trim($argv[1] ?? ''));
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    fwrite(STDERR, "Usage : php app/database/promouvoir_admin.php adresse@example.com\n");
    exit(1);
}

$pdo = Database::getConnection();
$stmt = $pdo->prepare('SELECT id, role FROM users WHERE lower(email) = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if ($user === false) {
    fwrite(STDERR, "Aucun compte ne correspond à cette adresse e-mail.\n");
    exit(1);
}

if ($user['role'] === 'admin') {
    echo "Ce compte est déjà administrateur.\n";
    exit(0);
}

$update = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = :id");
$update->execute(['id' => $user['id']]);

echo "Le compte a été promu administrateur.\n";
