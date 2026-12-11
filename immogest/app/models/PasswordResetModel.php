<?php

class PasswordResetModel
{
    private const TOKEN_BYTES = 32;

    public function autoriserDemande(string $ip): bool
    {
        $ip = mb_substr($ip, 0, 45);
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $pdo->exec("DELETE FROM password_reset_requests WHERE requested_at < datetime('now', '-1 day')");
            $limite = $pdo->prepare(
                "SELECT COUNT(*) FROM password_reset_requests
                 WHERE ip = ? AND requested_at >= datetime('now', '-15 minutes')"
            );
            $limite->execute([$ip]);

            if ((int) $limite->fetchColumn() >= 5) {
                $pdo->commit();
                return false;
            }

            $pdo->prepare('INSERT INTO password_reset_requests (ip) VALUES (?)')->execute([$ip]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function creerJeton(string $email): ?string
    {
        $stmt = Database::pdo()->prepare(
            'SELECT id FROM users WHERE email = ? AND actif = 1'
        );
        $stmt->execute([$email]);
        $userId = $stmt->fetchColumn();
        if ($userId === false) {
            return null;
        }

        $jeton = bin2hex(random_bytes(self::TOKEN_BYTES));
        $hachage = hash('sha256', $jeton);
        $expiration = (new DateTimeImmutable('now', new DateTimeZone('UTC')))
            ->modify('+1 hour')
            ->format('Y-m-d H:i:s');

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                "UPDATE password_reset_tokens
                 SET used_at = CURRENT_TIMESTAMP
                 WHERE user_id = ? AND used_at IS NULL"
            )->execute([(int) $userId]);

            $pdo->prepare(
                'INSERT INTO password_reset_tokens (user_id, token_hash, expires_at)
                 VALUES (?, ?, ?)'
            )->execute([(int) $userId, $hachage, $expiration]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return $jeton;
    }

    public function jetonValide(string $jeton): bool
    {
        if (!$this->formatValide($jeton)) {
            return false;
        }

        $stmt = Database::pdo()->prepare(
            "SELECT 1 FROM password_reset_tokens t
             JOIN users u ON u.id = t.user_id
             WHERE t.token_hash = ? AND t.used_at IS NULL
               AND t.expires_at > CURRENT_TIMESTAMP AND u.actif = 1"
        );
        $stmt->execute([hash('sha256', $jeton)]);
        return (bool) $stmt->fetchColumn();
    }

    public function reinitialiser(string $jeton, string $motDePasseHache): bool
    {
        if (!$this->formatValide($jeton)) {
            return false;
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $hachage = hash('sha256', $jeton);
            $selection = $pdo->prepare(
                "SELECT t.user_id FROM password_reset_tokens t
                 JOIN users u ON u.id = t.user_id
                 WHERE t.token_hash = ? AND t.used_at IS NULL
                   AND t.expires_at > CURRENT_TIMESTAMP AND u.actif = 1"
            );
            $selection->execute([$hachage]);
            $userId = $selection->fetchColumn();
            if ($userId === false) {
                $pdo->rollBack();
                return false;
            }

            $consommer = $pdo->prepare(
                "UPDATE password_reset_tokens
                 SET used_at = CURRENT_TIMESTAMP
                 WHERE token_hash = ? AND used_at IS NULL
                   AND expires_at > CURRENT_TIMESTAMP"
            );
            $consommer->execute([$hachage]);
            if ($consommer->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $pdo->prepare('UPDATE users SET mot_de_passe = ? WHERE id = ?')
                ->execute([$motDePasseHache, (int) $userId]);
            $pdo->prepare(
                "UPDATE password_reset_tokens SET used_at = CURRENT_TIMESTAMP
                 WHERE user_id = ? AND used_at IS NULL"
            )->execute([(int) $userId]);

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private function formatValide(string $jeton): bool
    {
        return preg_match('/\A[a-f0-9]{64}\z/D', $jeton) === 1;
    }
}
