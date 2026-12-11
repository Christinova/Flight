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

    // Liste blanche explicite : le profil ne peut modifier ni le rôle ni l'état du compte.
    public function updateProfile(int $id, string $nom, string $email): bool
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE users SET nom = ?, email = ? WHERE id = ? AND actif = 1'
        );
        $stmt->execute([$nom, $email, $id]);
        return $stmt->rowCount() === 1;
    }

    public function changePassword(int $id, string $ancienMotDePasse, string $nouveauHache): bool
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $lecture = $pdo->prepare(
                'SELECT mot_de_passe FROM users WHERE id = ? AND actif = 1'
            );
            $lecture->execute([$id]);
            $ancienHache = $lecture->fetchColumn();

            if (!is_string($ancienHache) || !password_verify($ancienMotDePasse, $ancienHache)) {
                $pdo->rollBack();
                return false;
            }

            $maj = $pdo->prepare(
                'UPDATE users SET mot_de_passe = ? WHERE id = ? AND mot_de_passe = ? AND actif = 1'
            );
            $maj->execute([$nouveauHache, $id, $ancienHache]);
            if ($maj->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            // Un ancien lien de réinitialisation ne doit plus pouvoir remplacer ce mot de passe.
            $pdo->prepare(
                "UPDATE password_reset_tokens SET used_at = CURRENT_TIMESTAMP
                 WHERE user_id = ? AND used_at IS NULL"
            )->execute([$id]);

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
