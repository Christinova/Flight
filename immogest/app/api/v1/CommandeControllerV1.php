<?php

require_once __DIR__ . '/../../models/OrderModel.php';

class CommandeControllerV1
{
    public static function lister(): void
    {
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';

        Reponse::ok(OrderModel::getByUser($userId, $isAdmin));
    }

    public static function lire(string $id): void
    {
        $orderId = (int) $id;
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        $commande = OrderModel::findById($orderId, $userId, $isAdmin);

        if ($commande === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        $commande['lignes'] = OrderModel::getLines($orderId);
        Reponse::ok($commande);
    }
}
