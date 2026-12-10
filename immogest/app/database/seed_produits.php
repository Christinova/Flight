<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../models/Database.php';

$pdo = Database::pdo();
$utilisateurs = $pdo->query(
    "SELECT id FROM users WHERE actif = 1 ORDER BY id"
)->fetchAll(PDO::FETCH_COLUMN);

$categories = $pdo->query(
    'SELECT nom, id FROM categorie'
)->fetchAll(PDO::FETCH_KEY_PAIR);
$categoriesParNom = array_map('intval', $categories);

if ($utilisateurs === []) {
    fwrite(STDERR, "Aucun utilisateur actif : impossible d'associer les annonces.\n");
    exit(1);
}

$annonces = [
    ['Maison', 'Maison avec jardin à louer', 'Maison familiale avec jardin et terrasse. Annonce de démonstration.', 'Antananarivo', 'Ambohibao', 850000, 'mois'],
    ['Appartement', 'Appartement lumineux au centre-ville', 'Appartement de deux chambres proche des commerces. Annonce de démonstration.', 'Antananarivo', 'Analamahitsy', 650000, 'mois'],
    ['Maison', 'Petite maison calme', 'Maison meublée avec cour, idéale pour un couple. Annonce de démonstration.', 'Antsirabe', 'Centre-ville', 420000, 'mois'],
    ['Appartement', 'Studio meublé et sécurisé', 'Studio équipé dans une résidence sécurisée. Annonce de démonstration.', 'Toamasina', 'Tanambao', 300000, 'mois'],
    ['Local commercial', 'Local commercial sur avenue', 'Local avec grande vitrine et accès direct depuis la rue. Annonce de démonstration.', 'Antananarivo', 'Ankorondrano', 1200000, 'mois'],
    ['Maison', 'Villa familiale avec parking', 'Villa de trois chambres avec parking privé. Annonce de démonstration.', 'Mahajanga', 'Amborovy', 900000, 'mois'],
    ['Appartement', 'Appartement proche des transports', 'Appartement rénové, lumineux et proche des transports. Annonce de démonstration.', 'Fianarantsoa', 'Haute-Ville', 380000, 'mois'],
    ['Maison', 'Maison avec deux chambres', 'Maison indépendante avec cuisine équipée. Annonce de démonstration.', 'Antananarivo', 'Ivandry', 780000, 'mois'],
];

$existe = $pdo->prepare(
    'SELECT 1 FROM produit WHERE user_id = ? AND titre = ? AND adresse = ?'
);
$insert = $pdo->prepare(
    'INSERT INTO produit
        (user_id, categorie_id, titre, description, adresse, ville, prix, unite_prix, statut)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, \'disponible\')'
);

$ajoutees = 0;
$pdo->beginTransaction();
try {
    foreach ($annonces as $index => [$nomCategorie, $titre, $description, $ville, $adresse, $prix, $unite]) {
        if (!isset($categoriesParNom[$nomCategorie])) {
            throw new RuntimeException("Catégorie manquante : $nomCategorie");
        }

        $userId = (int) $utilisateurs[$index % count($utilisateurs)];
        $existe->execute([$userId, $titre, $adresse]);
        if ($existe->fetchColumn()) {
            continue;
        }

        $insert->execute([
            $userId,
            $categoriesParNom[$nomCategorie],
            $titre,
            $description,
            $adresse,
            $ville,
            $prix,
            $unite,
        ]);
        $ajoutees++;
    }

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

echo "$ajoutees annonce(s) de démonstration ajoutée(s).\n";
