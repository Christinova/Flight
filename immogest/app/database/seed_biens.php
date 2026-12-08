<?php

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Ce script doit être exécuté en ligne de commande.\n");
    exit(1);
}

require_once __DIR__ . '/../models/Database.php';

$pdo = Database::getConnection();
$existingCount = (int) $pdo->query('SELECT COUNT(*) FROM biens')->fetchColumn();
if ($existingCount > 0) {
    echo "La table contient déjà des biens ; aucune donnée de démonstration n'a été ajoutée.\n";
    exit(0);
}

$users = $pdo->query('SELECT id FROM users WHERE actif = 1 ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
$types = $pdo->query('SELECT id FROM types_bien ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
if ($users === [] || $types === []) {
    fwrite(STDERR, "Il faut au moins un utilisateur actif et un type de bien pour créer les données.\n");
    exit(1);
}

$cities = ['Paris', 'Lyon', 'Marseille', 'Toulouse', 'Bordeaux', 'Lille'];
$statuses = ['disponible', 'reserve', 'vendu'];
$insert = $pdo->prepare(
    'INSERT INTO biens
        (user_id, type_id, titre, adresse, ville, surface, prix, statut)
     VALUES
        (:user_id, :type_id, :titre, :adresse, :ville, :surface, :prix, :statut)'
);

$pdo->beginTransaction();
foreach ($users as $userIndex => $userId) {
    for ($number = 1; $number <= 25; $number++) {
        $city = $cities[($number + $userIndex) % count($cities)];
        $insert->execute([
            'user_id' => (int) $userId,
            'type_id' => (int) $types[($number + $userIndex) % count($types)],
            'titre' => 'Bien de démonstration ' . $number . ' - ' . $city,
            'adresse' => ($number + 10) . ' rue de la Démonstration',
            'ville' => $city,
            'surface' => 35 + ($number * 3),
            'prix' => 100000 + ($number * 2500) + ($userIndex * 10000),
            'statut' => $statuses[($number + $userIndex) % count($statuses)],
        ]);
    }
}
$pdo->commit();

echo count($users) * 25 . " biens de démonstration créés.\n";
