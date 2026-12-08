<?php

require_once __DIR__ . '/Database.php';

class BienModel
{
    private const SORT_COLUMNS = [
        'titre' => 'b.titre',
        'type' => 't.nom',
        'ville' => 'b.ville',
        'statut' => 'b.statut',
        'surface' => 'b.surface',
        'prix' => 'b.prix',
        'created_at' => 'b.created_at',
    ];

    public static function types(): array
    {
        $stmt = Database::getConnection()->query(
            'SELECT id, nom FROM types_bien ORDER BY nom'
        );

        return $stmt->fetchAll();
    }

    public static function count(array $filters, int $userId, bool $isAdmin): int
    {
        [$where, $parameters] = self::buildWhere($filters, $userId, $isAdmin);
        $stmt = Database::getConnection()->prepare(
            'SELECT COUNT(*)
             FROM biens b
             WHERE ' . implode(' AND ', $where)
        );
        self::bind($stmt, $parameters);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public static function getAll(
        array $filters,
        int $userId,
        bool $isAdmin,
        string $sort,
        string $direction,
        int $limit,
        int $offset
    ): array {
        [$where, $parameters] = self::buildWhere($filters, $userId, $isAdmin);
        $sortColumn = self::SORT_COLUMNS[$sort] ?? self::SORT_COLUMNS['created_at'];
        $sortDirection = strtolower($direction) === 'asc' ? 'ASC' : 'DESC';

        $stmt = Database::getConnection()->prepare(
            'SELECT b.id, b.titre, b.ville, b.surface, b.prix, b.statut,
                    b.created_at, t.nom AS type
             FROM biens b
             JOIN types_bien t ON t.id = b.type_id
             WHERE ' . implode(' AND ', $where) . "
             ORDER BY $sortColumn $sortDirection, b.id DESC
             LIMIT :limit OFFSET :offset"
        );
        self::bind($stmt, $parameters);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function findById(int $id, int $userId, bool $isAdmin): ?array
    {
        $sql = 'SELECT b.id, b.titre, b.description, b.statut, b.prix,
                       b.surface, b.adresse, b.ville, b.created_at, t.nom AS type
                FROM biens b
                JOIN types_bien t ON t.id = b.type_id
                WHERE b.id = :id AND b.deleted_at IS NULL';
        $parameters = ['id' => $id];

        if (!$isAdmin) {
            $sql .= ' AND b.user_id = :user_id';
            $parameters['user_id'] = $userId;
        }

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($parameters);
        $bien = $stmt->fetch();

        return $bien === false ? null : $bien;
    }

    public static function findForEdit(int $id, int $userId, bool $isAdmin): ?array
    {
        $sql = 'SELECT id, type_id, titre, description, statut, prix, surface, adresse, ville
                FROM biens
                WHERE id = :id AND deleted_at IS NULL';
        $parameters = ['id' => $id];

        if (!$isAdmin) {
            $sql .= ' AND user_id = :user_id';
            $parameters['user_id'] = $userId;
        }

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($parameters);
        $bien = $stmt->fetch();

        return $bien === false ? null : $bien;
    }

    public static function create(array $data, int $userId): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO biens (user_id, type_id, titre, description, statut, prix, surface, adresse, ville)
             VALUES (:user_id, :type_id, :titre, :description, :statut, :prix, :surface, :adresse, :ville)'
        );
        $stmt->execute($data + ['user_id' => $userId]);

        return (int) Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data, int $userId, bool $isAdmin): bool
    {
        $sql = 'UPDATE biens
                SET type_id = :type_id, titre = :titre, description = :description,
                    statut = :statut, prix = :prix, surface = :surface,
                    adresse = :adresse, ville = :ville, updated_at = CURRENT_TIMESTAMP
                WHERE id = :id AND deleted_at IS NULL';
        $parameters = $data + ['id' => $id];

        if (!$isAdmin) {
            $sql .= ' AND user_id = :user_id';
            $parameters['user_id'] = $userId;
        }

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($parameters);

        return $stmt->rowCount() > 0;
    }

    private static function buildWhere(array $filters, int $userId, bool $isAdmin): array
    {
        $where = ['b.deleted_at IS NULL'];
        $parameters = [];

        if (!$isAdmin) {
            $where[] = 'b.user_id = :user_id';
            $parameters['user_id'] = $userId;
        }

        if (($filters['q'] ?? '') !== '') {
            $query = str_replace(
                ['\\', '%', '_'],
                ['\\\\', '\\%', '\\_'],
                $filters['q']
            );
            $pattern = '%' . $query . '%';
            $where[] = "(b.titre LIKE :q_titre ESCAPE char(92)
                         OR b.ville LIKE :q_ville ESCAPE char(92)
                         OR b.adresse LIKE :q_adresse ESCAPE char(92))";
            $parameters['q_titre'] = $pattern;
            $parameters['q_ville'] = $pattern;
            $parameters['q_adresse'] = $pattern;
        }

        if (($filters['type_id'] ?? null) !== null) {
            $where[] = 'b.type_id = :type_id';
            $parameters['type_id'] = $filters['type_id'];
        }

        if (($filters['statut'] ?? '') !== '') {
            $where[] = 'b.statut = :statut';
            $parameters['statut'] = $filters['statut'];
        }

        return [$where, $parameters];
    }

    private static function bind(\PDOStatement $stmt, array $parameters): void
    {
        foreach ($parameters as $name => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue(':' . $name, $value, $type);
        }
    }
}
