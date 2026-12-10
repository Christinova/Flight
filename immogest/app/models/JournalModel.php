<?php
class JournalModel
{
    public static function noter(int $userId, string $action, ?int $bienId, ?string $details = null): void
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO journal_actions (user_id, action, bien_id, details) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $action, $bienId, $details]);
    }
}
