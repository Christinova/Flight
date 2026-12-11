<?php

class DashboardModel
{
    public const SEUIL_STOCK_BAS = 3;
    public const DELAI_COMMANDE_RETARD_JOURS = 7;

    public function alertes(): array
    {
        $stock = Database::pdo()->prepare(
            "SELECT COUNT(*) FROM (
                SELECT c.id
                FROM categorie AS c
                LEFT JOIN produit AS p
                    ON p.categorie_id = c.id
                    AND p.deleted_at IS NULL
                    AND p.statut = 'disponible'
                GROUP BY c.id
                HAVING COUNT(p.id) <= :seuil
            )"
        );
        $stock->execute(['seuil' => self::SEUIL_STOCK_BAS]);

        $commandes = Database::pdo()->prepare(
            "SELECT COUNT(*)
             FROM orders
             WHERE status = 'validated'
               AND created_at <= datetime('now', :delai)"
        );
        $commandes->execute(['delai' => '-' . self::DELAI_COMMANDE_RETARD_JOURS . ' days']);

        return [
            'categories_stock_bas' => (int) $stock->fetchColumn(),
            'commandes_en_retard' => (int) $commandes->fetchColumn(),
        ];
    }

    public function statistiquesBiens(?int $userId, string $debutJourUtc, string $debutDemainUtc): array
    {
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN statut = 'disponible' THEN 1 ELSE 0 END) AS disponibles,
                    SUM(CASE WHEN statut = 'reserve' THEN 1 ELSE 0 END) AS reserves,
                    SUM(CASE WHEN statut = 'vendu' THEN 1 ELSE 0 END) AS vendus,
                    COALESCE(SUM(CASE WHEN statut = 'disponible' THEN prix ELSE 0 END), 0) AS valeur_disponible,
                    SUM(CASE WHEN created_at >= ? AND created_at < ? THEN 1 ELSE 0 END) AS ajoutes_aujourdhui
                FROM biens
                WHERE deleted_at IS NULL";
        $params = [$debutJourUtc, $debutDemainUtc];

        if ($userId !== null) {
            $sql .= ' AND user_id = ?';
            $params[] = $userId;
        }

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        $stats = $stmt->fetch();

        foreach (['total', 'disponibles', 'reserves', 'vendus', 'ajoutes_aujourdhui'] as $cle) {
            $stats[$cle] = (int) ($stats[$cle] ?? 0);
        }
        $stats['valeur_disponible'] = (float) ($stats['valeur_disponible'] ?? 0);

        return $stats;
    }

    public function statistiquesLocations(string $debutJourUtc, string $debutDemainUtc): array
    {
        $sql = "SELECT
                    COUNT(CASE WHEN statut = 'disponible' THEN 1 END) AS disponibles,
                    COUNT(CASE WHEN statut = 'reserve' THEN 1 END) AS reserves,
                    COUNT(CASE WHEN statut = 'loue' THEN 1 END) AS loues,
                    COUNT(CASE WHEN statut = 'indisponible' THEN 1 END) AS indisponibles,
                    COALESCE(SUM(CASE WHEN statut = 'disponible' AND unite_prix = 'mois' THEN prix ELSE 0 END), 0) AS loyers_mensuels_affiches,
                    SUM(CASE WHEN created_at >= ? AND created_at < ? THEN 1 ELSE 0 END) AS ajoutes_aujourdhui
                FROM produit
                WHERE deleted_at IS NULL";

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([$debutJourUtc, $debutDemainUtc]);
        $stats = $stmt->fetch();

        foreach (['disponibles', 'reserves', 'loues', 'indisponibles', 'ajoutes_aujourdhui'] as $cle) {
            $stats[$cle] = (int) ($stats[$cle] ?? 0);
        }
        $stats['loyers_mensuels_affiches'] = (float) ($stats['loyers_mensuels_affiches'] ?? 0);

        return $stats;
    }

    public function creationsParPeriode(
        string $table,
        ?int $userId,
        string $debutUtc,
        string $finUtc,
        string $formatPeriode,
        string $decalageSql
    ): array {
        if (!in_array($table, ['biens', 'produit'], true)) {
            throw new InvalidArgumentException('Source de données invalide.');
        }

        $expressionDate = $formatPeriode === 'mois'
            ? "strftime('%Y-%m', created_at, ?)"
            : 'date(created_at, ?)';
        $sql = "SELECT $expressionDate AS periode, COUNT(*) AS total
                FROM $table
                WHERE deleted_at IS NULL
                AND created_at >= ? AND created_at < ?";
        $params = [$decalageSql, $debutUtc, $finUtc];

        if ($table === 'biens' && $userId !== null) {
            $sql .= ' AND user_id = ?';
            $params[] = $userId;
        }

        $sql .= ' GROUP BY periode ORDER BY periode';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);

        $resultat = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $resultat[$ligne['periode']] = (int) $ligne['total'];
        }

        return $resultat;
    }
}
