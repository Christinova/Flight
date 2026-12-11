<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../models/Database.php';

$pdo = Database::pdo();
$categories = $pdo->query(
    'SELECT nom, id FROM categorie'
)->fetchAll(PDO::FETCH_KEY_PAIR);
$categoriesParNom = array_map('intval', $categories);

// Chaque annonce est attribuée à l'adresse utilisée par seed_proprietaires.php.
$annonces = [
    ['jean@gmail.com', 'Maison', 'Maison avec jardin à louer', 'Maison familiale avec jardin et terrasse. Annonce de démonstration.', 'Antananarivo', 'Ambohibao', 850000],
    ['marie@gmail.com', 'Appartement', 'Appartement lumineux au centre-ville', 'Appartement de deux chambres proche des commerces. Annonce de démonstration.', 'Antananarivo', 'Analamahitsy', 650000],
    ['paul@gmail.com', 'Maison', 'Petite maison calme', 'Maison meublée avec cour, idéale pour un couple. Annonce de démonstration.', 'Antsirabe', 'Centre-ville', 420000],
    ['sarah@gmail.com', 'Appartement', 'Studio meublé et sécurisé', 'Studio équipé dans une résidence sécurisée. Annonce de démonstration.', 'Toamasina', 'Tanambao', 300000],
    ['david@gmail.com', 'Local commercial', 'Local commercial sur avenue', 'Local avec grande vitrine et accès direct depuis la rue. Annonce de démonstration.', 'Antananarivo', 'Ankorondrano', 1200000],
    ['nina@gmail.com', 'Maison', 'Villa familiale avec parking', 'Villa de trois chambres avec parking privé. Annonce de démonstration.', 'Mahajanga', 'Amborovy', 900000],
    ['kevin@gmail.com', 'Appartement', 'Appartement proche des transports', 'Appartement rénové, lumineux et proche des transports. Annonce de démonstration.', 'Fianarantsoa', 'Haute-Ville', 380000],
    ['lina@gmail.com', 'Maison', 'Maison avec deux chambres', 'Maison indépendante avec cuisine équipée. Annonce de démonstration.', 'Antananarivo', 'Ivandry', 780000],
    ['thomas@gmail.com', 'Appartement', 'Appartement familial avec balcon', 'Appartement de trois pièces avec balcon. Annonce de démonstration.', 'Antananarivo', 'Ankadifotsy', 570000],
    ['emma@gmail.com', 'Maison', 'Maison de ville rénovée', 'Maison rénovée, proche des services et des transports. Annonce de démonstration.', 'Antsirabe', 'Antsenakely', 490000],
];

$trouverUtilisateur = $pdo->prepare(
    'SELECT id FROM users WHERE email = ? AND actif = 1'
);
$existe = $pdo->prepare(
    'SELECT 1 FROM produit WHERE user_id = ? AND titre = ? AND adresse = ?'
);
$ajouter = $pdo->prepare(
    "INSERT INTO produit
        (user_id, categorie_id, titre, description, ville, adresse, prix, unite_prix, statut)
     VALUES (?, ?, ?, ?, ?, ?, ?, 'mois', 'disponible')"
);

$ajoutees = 0;
$pdo->beginTransaction();
try {
    foreach ($annonces as [$email, $nomCategorie, $titre, $description, $ville, $adresse, $prix]) {
        if (!isset($categoriesParNom[$nomCategorie])) {
            throw new RuntimeException("Catégorie manquante : $nomCategorie. Lancez d'abord app/database/init.php.");
        }

        $trouverUtilisateur->execute([$email]);
        $userId = $trouverUtilisateur->fetchColumn();
        if ($userId === false) {
            continue;
        }

        $existe->execute([(int) $userId, $titre, $adresse]);
        if ($existe->fetchColumn()) {
            continue;
        }

        $ajouter->execute([
            (int) $userId,
            $categoriesParNom[$nomCategorie],
            $titre,
            $description,
            $ville,
            $adresse,
            $prix,
        ]);
        $ajoutees++;
    }

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

echo "$ajoutees annonce(s) de démonstration ajoutée(s).\n";
