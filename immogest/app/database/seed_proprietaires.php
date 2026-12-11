<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../models/Database.php';

$pdo = Database::pdo();

$proprietaires = [
    ['Jean Rakoto', 'jean@gmail.com', 'Jean12345'],
    ['Marie Rabe', 'marie@gmail.com', 'Marie12345'],
    ['Paul Randria', 'paul@gmail.com', 'Paul12345'],
    ['Sarah Andria', 'sarah@gmail.com', 'Sarah12345'],
    ['David Rakotobe', 'david@gmail.com', 'David12345'],
    ['Nina Rasoanaivo', 'nina@gmail.com', 'Nina12345'],
    ['Kevin Rajaonarison', 'kevin@gmail.com', 'Kevin12345'],
    ['Lina Razafindrakoto', 'lina@gmail.com', 'Lina12345'],
    ['Thomas Rabe', 'thomas@gmail.com', 'Thomas12345'],
    ['Emma Rakoto', 'emma@gmail.com', 'Emma12345']
];

$sql = 'INSERT OR IGNORE INTO users
        (nom, email, mot_de_passe, role, actif, email_verified_at)
        VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)';

$stmt = $pdo->prepare($sql);

foreach ($proprietaires as $proprietaire) {

    $nom = $proprietaire[0];
    $email = $proprietaire[1];
    $motDePasse = password_hash($proprietaire[2], PASSWORD_DEFAULT);

    $stmt->execute([
        $nom,
        $email,
        $motDePasse,
        'agent',
        1
    ]);
}

echo "Les propriétaires ont été ajoutés avec succès.\n";

// Ajouter aussi une annonce de démonstration à chacun des propriétaires seedés.
require __DIR__ . '/seed_produits.php';
