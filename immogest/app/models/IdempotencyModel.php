<?php

class IdempotencyModel
{
    public static function cleValide(string $cle): bool
    {
        return preg_match('/\A[a-f0-9]{64}\z/', $cle) === 1;
    }

    public static function ressourceDejaCreee(
        PDO $pdo,
        int $userId,
        string $action,
        string $cle
    ): ?int {
        $stmt = $pdo->prepare(
            'SELECT resource_id FROM idempotency_receipts
             WHERE user_id = ? AND action = ? AND request_key = ?'
        );
        $stmt->execute([$userId, $action, $cle]);
        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    public static function memoriser(
        PDO $pdo,
        int $userId,
        string $action,
        string $cle,
        int $resourceId
    ): void {
        $stmt = $pdo->prepare(
            'INSERT INTO idempotency_receipts (user_id, action, request_key, resource_id)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $action, $cle, $resourceId]);
    }
}
