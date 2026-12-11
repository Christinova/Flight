<?php

class UserPreferenceModel
{
    public const LANGUES = ['fr', 'en'];

    public function trouver(int $userId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT language, notifications_enabled
             FROM user_preferences
             WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        $preferences = $stmt->fetch();

        return $preferences ?: [
            'language' => 'fr',
            'notifications_enabled' => 1,
        ];
    }

    public function enregistrer(int $userId, string $language, bool $notificationsEnabled): void
    {
        if (!in_array($language, self::LANGUES, true)) {
            throw new InvalidArgumentException('Langue non prise en charge.');
        }

        $stmt = Database::pdo()->prepare(
            'INSERT INTO user_preferences (user_id, language, notifications_enabled, updated_at)
             VALUES (:user_id, :language, :notifications_enabled, CURRENT_TIMESTAMP)
             ON CONFLICT(user_id) DO UPDATE SET
                language = excluded.language,
                notifications_enabled = excluded.notifications_enabled,
                updated_at = CURRENT_TIMESTAMP'
        );
        $stmt->execute([
            'user_id' => $userId,
            'language' => $language,
            'notifications_enabled' => $notificationsEnabled ? 1 : 0,
        ]);
    }
}
