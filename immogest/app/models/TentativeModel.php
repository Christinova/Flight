<?php
class TentativeModel
{
    private const MAX = 5;                  // échecs autorisés
    private const FENETRE = '-15 minutes';  // période de comptage

    public function tropDEchecs(string $email, string $ip): bool
    {
        $stmt = Database::pdo()->prepare(
            "SELECT COUNT(*) FROM tentatives_connexion
             WHERE email = ? AND ip = ? AND created_at > datetime('now', ?)"
        );
        $stmt->execute([$email, $ip, self::FENETRE]);
        return (int) $stmt->fetchColumn() >= self::MAX;
    }

    public function enregistrerEchec(string $email, string $ip): void
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO tentatives_connexion (email, ip) VALUES (?, ?)'
        );
        $stmt->execute([$email, $ip]);
    }

    public function effacer(string $email, string $ip): void
    {
        $stmt = Database::pdo()->prepare(
            'DELETE FROM tentatives_connexion WHERE email = ? AND ip = ?'
        );
        $stmt->execute([$email, $ip]);
    }
}
