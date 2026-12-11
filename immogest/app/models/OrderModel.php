<?php

require_once __DIR__ . '/Database.php';

class OrderModel
{
    public const MAX_LINES = 3;

    private const STATUS_TRANSITIONS = [
        'draft' => ['validated', 'cancelled'],
        'validated' => ['delivered', 'cancelled'],
        'delivered' => [],
        'cancelled' => [],
    ];

    public static function getByUser(int $userId, bool $isAdmin, bool $enRetard = false): array
    {
        $pdo = Database::pdo();
        $sql = 'SELECT o.id, o.user_id, o.status, o.total, o.created_at,
                       u.nom AS client
                FROM orders o
                JOIN users u ON u.id = o.user_id';
        $parameters = [];

        if (!$isAdmin) {
            $sql .= ' WHERE o.user_id = :user_id';
            $parameters['user_id'] = $userId;
        }

        if ($enRetard) {
            $sql .= $isAdmin ? ' WHERE ' : ' AND ';
            $sql .= "o.status = 'validated'
                     AND o.created_at <= datetime('now', :delai_retard)";
            $parameters['delai_retard'] = '-' . DashboardModel::DELAI_COMMANDE_RETARD_JOURS . ' days';
        }

        $sql .= ' ORDER BY o.created_at DESC, o.id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($parameters);

        return $stmt->fetchAll();
    }

    public static function findById(int $orderId, int $userId, bool $isAdmin): ?array
    {
        $sql = 'SELECT o.id, o.user_id, o.status, o.total, o.created_at,
                       u.nom AS client
                FROM orders o
                JOIN users u ON u.id = o.user_id
                WHERE o.id = :id';
        $parameters = ['id' => $orderId];

        if (!$isAdmin) {
            $sql .= ' AND o.user_id = :user_id';
            $parameters['user_id'] = $userId;
        }

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($parameters);
        $order = $stmt->fetch();

        return $order === false ? null : $order;
    }

    public static function getLines(int $orderId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT ol.id AS line_id, ol.bien_id, ol.quantity, ol.unit_price,
                    b.titre AS bien_titre
             FROM order_lines ol
             JOIN biens b ON b.id = ol.bien_id
             WHERE ol.order_id = :order_id
             ORDER BY ol.id'
        );
        $stmt->execute(['order_id' => $orderId]);

        return $stmt->fetchAll();
    }

    public static function getStatusHistory(int $orderId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT h.old_status, h.new_status, h.created_at, u.nom AS utilisateur
             FROM order_status_history h
             JOIN users u ON u.id = h.user_id
             WHERE h.order_id = :order_id
             ORDER BY h.created_at ASC, h.id ASC'
        );
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    public static function getAvailableBiens(
        int $userId,
        bool $isAdmin,
        array $includeBienIds = []
    ): array {
        $where = [$isAdmin ? 'deleted_at IS NULL' : '(deleted_at IS NULL AND user_id = :user_id)'];
        $parameters = [];

        if (!$isAdmin) {
            $parameters['user_id'] = $userId;
        }                                                                                                                                                                                                                                                                                                                                                                                                                                                                           

        $includeBienIds = array_values(array_unique(array_filter(
            array_map('intval', $includeBienIds),
            static fn (int $id): bool => $id > 0
        )));
        if ($includeBienIds !== []) {
            $placeholders = [];
            foreach ($includeBienIds as $index => $bienId) {
                $placeholder = ':included_bien_' . $index;
                $placeholders[] = $placeholder;
                $parameters['included_bien_' . $index] = $bienId;
            }
            $where[] = 'id IN (' . implode(', ', $placeholders) . ')';
        }

        $sql = 'SELECT id, titre, prix
                FROM biens
                WHERE (' . implode(' OR ', $where) . ')';
        $sql .= ' ORDER BY titre';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($parameters);

        return $stmt->fetchAll();
    }

    public static function create(
        int $userId,
        bool $isAdmin,
        array $lines,
        ?string $requestKey = null
    ): int
    {
        self::validateLineCount($lines);

        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            if ($requestKey !== null) {
                $existingId = IdempotencyModel::ressourceDejaCreee(
                    $pdo,
                    $userId,
                    'order:create',
                    $requestKey
                );
                if ($existingId !== null) {
                    $pdo->commit();
                    return $existingId;
                }
            }

            $stmt = $pdo->prepare(
                "INSERT INTO orders (user_id, status, total)
                 VALUES (:user_id, 'draft', 0)"
            );
            $stmt->execute(['user_id' => $userId]);
            $orderId = (int) $pdo->lastInsertId();

            self::insertLines($pdo, $orderId, $userId, $isAdmin, $lines, []);
            self::recalculateTotal($pdo, $orderId);
            if ($requestKey !== null) {
                IdempotencyModel::memoriser($pdo, $userId, 'order:create', $requestKey, $orderId);
            }

            $pdo->commit();
            return $orderId;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function updateLines(int $orderId, int $userId, bool $isAdmin, array $lines): bool
    {
        self::validateLineCount($lines);

        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $orderStmt = $pdo->prepare(
                "SELECT id FROM orders
                 WHERE id = :id AND user_id = :user_id AND status = 'draft'"
            );
            $orderStmt->execute([
                'id' => $orderId,
                'user_id' => $userId,
            ]);
            if ($orderStmt->fetchColumn() === false) {
                $pdo->rollBack();
                return false;
            }

            $oldLinesStmt = $pdo->prepare(
                'SELECT id, bien_id, unit_price
                 FROM order_lines
                 WHERE order_id = :order_id'
            );
            $oldLinesStmt->execute(['order_id' => $orderId]);
            $oldLines = [];
            foreach ($oldLinesStmt->fetchAll() as $oldLine) {
                $oldLines[(int) $oldLine['id']] = $oldLine;
            }

            $pdo->prepare('DELETE FROM order_lines WHERE order_id = :order_id')
                ->execute(['order_id' => $orderId]);
            self::insertLines($pdo, $orderId, $userId, $isAdmin, $lines, $oldLines);
            self::recalculateTotal($pdo, $orderId);

            $pdo->commit();
            return true;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function availableStatusTransitions(string $status): array
    {
        return self::STATUS_TRANSITIONS[$status] ?? [];
    }

    public static function changeStatus(int $orderId, string $newStatus, int $userId): bool
    {
        if (!in_array($newStatus, ['draft', 'validated', 'delivered', 'cancelled'], true)) {
            return false;
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT status FROM orders WHERE id = :id');
            $stmt->execute(['id' => $orderId]);
            $currentStatus = $stmt->fetchColumn();
            if ($currentStatus === false || !in_array($newStatus, self::availableStatusTransitions($currentStatus), true)) {
                $pdo->rollBack();
                return false;
            }

            $update = $pdo->prepare(
                'UPDATE orders SET status = :status WHERE id = :id AND status = :current_status'
            );
            $update->execute(['status' => $newStatus, 'id' => $orderId, 'current_status' => $currentStatus]);
            if ($update->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }
            $history = $pdo->prepare(
                'INSERT INTO order_status_history (order_id, old_status, new_status, user_id)
                 VALUES (:order_id, :old_status, :new_status, :user_id)'
            );
            $history->execute([
                'order_id' => $orderId,
                'old_status' => $currentStatus,
                'new_status' => $newStatus,
                'user_id' => $userId,
            ]);
            $pdo->commit();
            return true;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    private static function insertLines(
        PDO $pdo,
        int $orderId,
        int $userId,
        bool $isAdmin,
        array $lines,
        array $oldLines
    ): void {
        $insert = $pdo->prepare(
            'INSERT INTO order_lines (order_id, bien_id, quantity, unit_price)
             VALUES (:order_id, :bien_id, :quantity, :unit_price)'
        );
        $seenLineIds = [];

        foreach ($lines as $line) {
            $lineId = $line['line_id'] ?? null;
            $bienId = (int) $line['bien_id'];
            $quantity = (int) $line['quantity'];
            $oldLine = null;

            if ($lineId !== null) {
                $lineId = (int) $lineId;
                if (!isset($oldLines[$lineId]) || isset($seenLineIds[$lineId])) {
                    throw new InvalidArgumentException('Ligne de commande invalide.');
                }
                $seenLineIds[$lineId] = true;
                $oldLine = $oldLines[$lineId];
            }

            if ($oldLine !== null && (int) $oldLine['bien_id'] === $bienId) {
                $unitPrice = (float) $oldLine['unit_price'];
            } else {
                $unitPrice = self::getBienPrice($pdo, $bienId, $userId, $isAdmin);
            }

            $insert->execute([
                'order_id' => $orderId,
                'bien_id' => $bienId,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
            ]);
        }
    }

    private static function getBienPrice(PDO $pdo, int $bienId, int $userId, bool $isAdmin): float
    {
        $sql = 'SELECT prix FROM biens WHERE id = :bien_id AND deleted_at IS NULL';
        $parameters = ['bien_id' => $bienId];
        if (!$isAdmin) {
            $sql .= ' AND user_id = :user_id';
            $parameters['user_id'] = $userId;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parameters);
        $price = $stmt->fetchColumn();
        if ($price === false) {
            throw new InvalidArgumentException('Bien introuvable ou non autorisé.');
        }

        return (float) $price;
    }

    private static function recalculateTotal(PDO $pdo, int $orderId): void
    {
        $stmt = $pdo->prepare(
            'UPDATE orders
             SET total = (
                 SELECT COALESCE(SUM(quantity * unit_price), 0)
                 FROM order_lines
                 WHERE order_id = :order_id
             )
             WHERE id = :order_id'
        );
        $stmt->execute(['order_id' => $orderId]);
    }

    private static function validateLineCount(array $lines): void
    {
        if (count($lines) < 1 || count($lines) > self::MAX_LINES) {
            throw new InvalidArgumentException('Une commande doit contenir entre 1 et 3 lignes.');
        }
    }
}
