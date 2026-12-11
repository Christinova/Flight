<?php

class EmailVerificationModel
{
    private const TOKEN_BYTES = 32;

    public function creerJeton(int $userId, string $nouvelEmail): string
    {
        $jeton = bin2hex(random_bytes(self::TOKEN_BYTES));
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $pdo->prepare(
                'UPDATE email_verification_tokens SET used_at = CURRENT_TIMESTAMP
                 WHERE user_id = ? AND used_at IS NULL'
            )->execute([$userId]);

            $expiration = (new DateTimeImmutable('now', new DateTimeZone('UTC')))
                ->modify('+24 hours')->format('Y-m-d H:i:s');
            $pdo->prepare(
                'INSERT INTO email_verification_tokens (user_id, target_email, token_hash, expires_at)
                 VALUES (?, ?, ?, ?)'
            )->execute([$userId, $nouvelEmail, hash('sha256', $jeton), $expiration]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return $jeton;
    }

    public function emailEnAttente(int $userId): ?string
    {
        $stmt = Database::pdo()->prepare(
            "SELECT target_email FROM email_verification_tokens
             WHERE user_id = ? AND used_at IS NULL
             ORDER BY created_at DESC LIMIT 1"
        );
        $stmt->execute([$userId]);
        $email = $stmt->fetchColumn();
        return is_string($email) ? $email : null;
    }

    public function annulerDemande(int $userId): void
    {
        Database::pdo()->prepare(
            'UPDATE email_verification_tokens SET used_at = CURRENT_TIMESTAMP
             WHERE user_id = ? AND used_at IS NULL'
        )->execute([$userId]);
    }

    public function emailDisponible(string $email, int $saufUserId): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT 1 FROM users WHERE email = ? AND id <> ? LIMIT 1'
        );
        $stmt->execute([$email, $saufUserId]);
        if ($stmt->fetchColumn()) {
            return false;
        }

        $stmt = Database::pdo()->prepare(
            "SELECT 1 FROM email_verification_tokens
             WHERE target_email = ? AND user_id <> ? AND used_at IS NULL
               AND expires_at > CURRENT_TIMESTAMP LIMIT 1"
        );
        $stmt->execute([$email, $saufUserId]);
        return !$stmt->fetchColumn();
    }

    public function autoriserRenvoi(int $userId): bool
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                "DELETE FROM email_verification_requests WHERE requested_at < datetime('now', '-1 day')"
            )->execute();
            $compte = $pdo->prepare(
                "SELECT COUNT(*) FROM email_verification_requests
                 WHERE user_id = ? AND requested_at >= datetime('now', '-15 minutes')"
            );
            $compte->execute([$userId]);
            if ((int) $compte->fetchColumn() >= 5) {
                $pdo->commit();
                return false;
            }
            $pdo->prepare('INSERT INTO email_verification_requests (user_id) VALUES (?)')
                ->execute([$userId]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function verifier(string $jeton): ?array
    {
        if (preg_match('/\A[a-f0-9]{64}\z/D', $jeton) !== 1) {
            return null;
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $selection = $pdo->prepare(
                "SELECT t.id AS token_id, t.user_id, t.target_email
                 FROM email_verification_tokens t
                 JOIN users u ON u.id = t.user_id
                 WHERE t.token_hash = ? AND t.used_at IS NULL
                   AND t.expires_at > CURRENT_TIMESTAMP AND u.actif = 1"
            );
            $selection->execute([hash('sha256', $jeton)]);
            $token = $selection->fetch(PDO::FETCH_ASSOC);
            if (!$token) {
                $pdo->rollBack();
                return null;
            }

            $conflit = $pdo->prepare('SELECT 1 FROM users WHERE email = ? AND id <> ? LIMIT 1');
            $conflit->execute([$token['target_email'], $token['user_id']]);
            if ($conflit->fetchColumn()) {
                $pdo->prepare('UPDATE email_verification_tokens SET used_at = CURRENT_TIMESTAMP WHERE id = ?')
                    ->execute([$token['token_id']]);
                $pdo->commit();
                return null;
            }

            $consume = $pdo->prepare(
                "UPDATE email_verification_tokens SET used_at = CURRENT_TIMESTAMP
                 WHERE id = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP"
            );
            $consume->execute([$token['token_id']]);
            if ($consume->rowCount() !== 1) {
                $pdo->rollBack();
                return null;
            }

            $pdo->prepare(
                'UPDATE users SET email = ?, email_verified_at = CURRENT_TIMESTAMP WHERE id = ? AND actif = 1'
            )->execute([$token['target_email'], $token['user_id']]);
            $pdo->prepare(
                'UPDATE email_verification_tokens SET used_at = CURRENT_TIMESTAMP
                 WHERE user_id = ? AND used_at IS NULL'
            )->execute([$token['user_id']]);
            $pdo->commit();
            return ['id' => (int) $token['user_id'], 'email' => $token['target_email']];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
