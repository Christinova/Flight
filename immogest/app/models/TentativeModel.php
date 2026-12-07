<?php

require_once __DIR__ . '/Database.php';

class TentativeModel
{
    public static function enregistrerEchec(string $email, string $ip): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO tentatives_connexion (email, ip, created_at)
             VALUES (:email, :ip, CURRENT_TIMESTAMP)'
        );
        $stmt->execute([
            'email' => $email,
            'ip' => $ip,
        ]);
    }

    public static function compterEchecsRecents(string $email): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM tentatives_connexion
             WHERE email = :email
               AND created_at > datetime('now', '-15 minutes')"
        );
        $stmt->execute(['email' => $email]);

        return (int) $stmt->fetchColumn();
    }

    public static function effacerEchecs(string $email): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'DELETE FROM tentatives_connexion WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);
    }
}
