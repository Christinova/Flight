<?php
class UserModel
{
    public function findByEmail(string $email): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // Liste pour l'admin : jamais le mot de passe
    public function all(): array
    {
        return Database::pdo()
            ->query('SELECT id, nom, email, role, actif, created_at FROM users ORDER BY created_at DESC')
            ->fetchAll();
    }

    // Le rôle n'est jamais passé en paramètre : la base met 'agent' par défaut
    public function create(string $nom, string $email, string $motDePasseHache): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO users (nom, email, mot_de_passe) VALUES (?, ?, ?)'
        );
        $stmt->execute([$nom, $email, $motDePasseHache]);
        return (int) Database::pdo()->lastInsertId();
    }
}
