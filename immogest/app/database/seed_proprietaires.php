<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$motDePasse = getenv('IMMOGEST_DEMO_PASSWORD');
if (!is_string($motDePasse) || strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
    fwrite(STDERR, "Définissez IMMOGEST_DEMO_PASSWORD (8 à 72 caractères) dans l'environnement avant le seed.\n");
    exit(1);
}

require_once __DIR__ . '/../models/Database.php';

$pdo = Database::pdo();

$proprietaires = [
    ['Jean Rakoto', 'jean@gmail.com'],
    ['Marie Rabe', 'marie@gmail.com'],
    ['Paul Randria', 'paul@gmail.com'],
    ['Sarah Andria', 'sarah@gmail.com'],
    ['David Rakotobe', 'david@gmail.com'],
    ['Nina Rasoanaivo', 'nina@gmail.com'],
    ['Kevin Rajaonarison', 'kevin@gmail.com'],
    ['Lina Razafindrakoto', 'lina@gmail.com'],
    ['Thomas Rabe', 'thomas@gmail.com'],
    ['Emma Rakoto', 'emma@gmail.com']
];

$sql = 'INSERT OR IGNORE INTO users
        (nom, email, mot_de_passe, role, actif, email_verified_at)
        VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)';

$stmt = $pdo->prepare($sql);

foreach ($proprietaires as $proprietaire) {

    $nom = $proprietaire[0];
    $email = $proprietaire[1];
    $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);
    if ($motDePasseHache === false) {
        throw new RuntimeException('Impossible de hacher le mot de passe de démonstration.');
    }

    $stmt->execute([
        $nom,
        $email,
        $motDePasseHache,
        'agent',
        1
    ]);
}

echo "Les propriétaires ont été ajoutés avec succès.\n";

// Ajouter aussi une annonce de démonstration à chacun des propriétaires seedés.
require __DIR__ . '/seed_produits.php';
