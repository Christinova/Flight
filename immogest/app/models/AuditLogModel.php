<?php

class AuditLogModel
{
    public const ACTIONS = [
        'connexion_echouee',
        'bien_supprime_logiquement',
        'bien_supprime_definitivement',
        'bien_restaure',
        'produit_supprime_logiquement',
        'role_modifie',
    ];

    public static function enregistrer(
        ?int $userId,
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $oldRole = null,
        ?string $newRole = null,
        ?PDO $pdo = null
    ): void {
        if (!in_array($action, self::ACTIONS, true)) {
            throw new InvalidArgumentException('Action de journal inconnue.');
        }
        if ($oldRole !== null && !in_array($oldRole, ['agent', 'admin'], true)) {
            throw new InvalidArgumentException('Ancien rôle invalide.');
        }
        if ($newRole !== null && !in_array($newRole, ['agent', 'admin'], true)) {
            throw new InvalidArgumentException('Nouveau rôle invalide.');
        }

        $pdo ??= Database::pdo();
        $stmt = $pdo->prepare(
            'INSERT INTO audit_log (user_id, action, entity_type, entity_id, old_role, new_role)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $action, $entityType, $entityId, $oldRole, $newRole]);
    }

    public static function actions(): array
    {
        return self::ACTIONS;
    }

    public static function compter(array $filtres): int
    {
        [$where, $params] = self::conditions($filtres);
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM audit_log a' . $where);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function lister(array $filtres, int $limite, int $offset): array
    {
        [$where, $params] = self::conditions($filtres);
        $stmt = Database::pdo()->prepare(
            'SELECT a.id, a.user_id, a.action, a.entity_type, a.entity_id,
                    a.old_role, a.new_role, a.created_at,
                    u.nom AS user_nom
             FROM audit_log a
             LEFT JOIN users u ON u.id = a.user_id' . $where . '
             ORDER BY a.created_at DESC, a.id DESC
             LIMIT :limit OFFSET :offset'
        );
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value);
        }
        $stmt->bindValue(':limit', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private static function conditions(array $filtres): array
    {
        $conditions = [];
        $params = [];

        $action = $filtres['action'] ?? '';
        if (is_string($action) && in_array($action, self::ACTIONS, true)) {
            $conditions[] = 'a.action = :action';
            $params[':action'] = $action;
        }

        $userId = filter_var($filtres['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId !== false && $userId !== null) {
            $conditions[] = 'a.user_id = :user_id';
            $params[':user_id'] = $userId;
        }

        $dateFrom = self::dateValide($filtres['date_debut'] ?? null);
        if ($dateFrom !== null) {
            $conditions[] = 'a.created_at >= :date_from';
            $params[':date_from'] = $dateFrom . ' 00:00:00';
        }

        $dateTo = self::dateValide($filtres['date_fin'] ?? null);
        if ($dateTo !== null) {
            $conditions[] = "a.created_at < datetime(:date_to, '+1 day')";
            $params[':date_to'] = $dateTo . ' 00:00:00';
        }

        return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $params];
    }

    private static function dateValide($date): ?string
    {
        if (!is_string($date) || preg_match('/\A\d{4}-\d{2}-\d{2}\z/D', $date) !== 1) {
            return null;
        }
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date ? $date : null;
    }
}
