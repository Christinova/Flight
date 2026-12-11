<?php
// Usage : php app/database/promouvoir_admin.php email@gmail.com
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../models/Database.php';
require __DIR__ . '/../models/AuditLogModel.php';

$email = strtolower(trim($argv[1] ?? ''));
if ($email === '') {
    fwrite(STDERR, "Usage : php app/database/promouvoir_admin.php email@gmail.com\n");
    exit(1);
}

$pdo = Database::pdo();
$pdo->beginTransaction();
try {
    $lecture = $pdo->prepare('SELECT id, role FROM users WHERE email = ?');
    $lecture->execute([$email]);
    $user = $lecture->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $pdo->rollBack();
        echo "Aucun compte avec cet e-mail.\n";
        exit(0);
    }

    if ($user['role'] === 'admin') {
        $pdo->commit();
        echo "Ce compte est déjà administrateur.\n";
        exit(0);
    }

    $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?")
        ->execute([(int) $user['id']]);
    AuditLogModel::enregistrer(
        (int) $user['id'],
        'role_modifie',
        'utilisateur',
        (int) $user['id'],
        (string) $user['role'],
        'admin',
        $pdo
    );
    $pdo->commit();
    echo "OK : le rôle du compte a été modifié.\n";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}
