<?php

require_once __DIR__ . '/../models/BienModel.php';

class BienDetailController
{
    public function show(int $id): void
    {
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        $bien = BienModel::findById($id, $userId, $isAdmin);

        if ($bien === null) {
            Flight::response()->status(404);
            Flight::render('pages/404', ['titre' => 'Bien introuvable']);
            return;
        }

        Flight::render('pages/bien_detail', [
            'titre' => $bien['titre'],
            'bien' => $bien,
        ]);
    }
}