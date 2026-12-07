<?php

require_once __DIR__ . '/Database.php';

class UserModel
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, nom, email, mot_de_passe, role
             FROM users
             WHERE lower(email) = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public static function create(string $nom, string $email, string $passwordHash): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO users (nom, email, mot_de_passe, role)
             SELECT :nom, :email, :mot_de_passe, 'agent'
             WHERE NOT EXISTS (
                 SELECT 1 FROM users WHERE lower(email) = :email_lower
             )
             ON CONFLICT(email) DO NOTHING"
        );
        $stmt->execute([
            'nom' => $nom,
            'email' => $email,
            'mot_de_passe' => $passwordHash,
            'email_lower' => $email,
        ]);

        return $stmt->rowCount() === 1;
    }
}
