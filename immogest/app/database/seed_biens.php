<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../models/Database.php';
$pdo = Database::pdo();

if ((int) $pdo->query('SELECT COUNT(*) FROM biens')->fetchColumn() > 0) {
    fwrite(STDERR, "La table biens contient déjà des données. Aucune donnée n'a été modifiée.\n");
    exit(1);
}

$users = $pdo->query('SELECT id FROM users')->fetchAll(PDO::FETCH_COLUMN);
$types = $pdo->query('SELECT id, nom FROM types_bien')->fetchAll();
$villes = ['Paris', 'Lyon', 'Marseille', 'Lille', 'Nantes', 'Bordeaux'];
$rues = ['rue des Lilas', 'avenue du Parc', 'boulevard Central', 'impasse du Moulin', 'rue de la Gare'];
$adjectifs = ['lumineux', 'rénové', 'calme', 'spacieux', 'proche commerces', 'avec vue'];
$statuts = ['disponible', 'disponible', 'disponible', 'reserve', 'vendu'];

if ($users === [] || $types === []) {
    fwrite(STDERR, "Impossible de créer les biens : aucun utilisateur ou type de bien disponible.\n");
    exit(1);
}

$stmt = $pdo->prepare(
    'INSERT INTO biens (user_id, type_id, titre, adresse, ville, surface, prix, statut, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);

$total = 0;
$pdo->beginTransaction();
try {
    foreach ($users as $userId) {
        for ($i = 0; $i < 25; $i++) {
            $type = $types[array_rand($types)];
            $surface = $type['nom'] === 'Terrain' ? mt_rand(200, 2000) : mt_rand(25, 250);
            $prix = (int) round($surface * mt_rand(1500, 4500), -3);

            $stmt->execute([
                $userId,
                $type['id'],
                $type['nom'] . ' ' . $adjectifs[array_rand($adjectifs)],
                mt_rand(1, 120) . ' ' . $rues[array_rand($rues)],
                $villes[array_rand($villes)],
                $surface,
                $prix,
                $statuts[array_rand($statuts)],
                date('Y-m-d H:i:s', time() - mt_rand(0, 120 * 86400)),
            ]);
            $total++;
        }
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

echo "$total biens créés.\n";
