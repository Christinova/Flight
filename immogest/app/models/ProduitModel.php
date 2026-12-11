<?php

class ProduitModel
{
    public function categories(): array
    {
        $sql = 'SELECT id, nom FROM categorie ORDER BY nom';

        return Database::pdo()->query($sql)->fetchAll();
    }

    public function lister(string $recherche = '', int $categorieId = 0, bool $stockBas = false): array
    {
        $sql = 'SELECT
                    p.*,
                    c.nom AS categorie_nom,
                    u.nom AS proprietaire_nom
                FROM produit p
                JOIN categorie c ON c.id = p.categorie_id
                JOIN users u ON u.id = p.user_id
                WHERE p.deleted_at IS NULL
                AND p.statut = ?';

        $params = ['disponible'];

        if ($recherche !== '') {
            $sql .= ' AND (
                p.titre LIKE ?
                OR p.description LIKE ?
                OR p.ville LIKE ?
            )';

            $mot = '%' . $recherche . '%';

            $params[] = $mot;
            $params[] = $mot;
            $params[] = $mot;
        }

        if ($categorieId > 0) {
            $sql .= ' AND p.categorie_id = ?';
            $params[] = $categorieId;
        }

        if ($stockBas) {
            $sql .= " AND p.categorie_id IN (
                SELECT categorie_id
                FROM produit
                WHERE deleted_at IS NULL AND statut = 'disponible'
                GROUP BY categorie_id
                HAVING COUNT(*) <= ?
            )";
            $params[] = DashboardModel::SEUIL_STOCK_BAS;
        }

        $sql .= ' ORDER BY p.created_at DESC, p.id DESC';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function trouverDisponible(int $id): ?array
    {
        $sql = 'SELECT
                    p.*,
                    c.nom AS categorie_nom,
                    u.nom AS proprietaire_nom
                FROM produit p
                JOIN categorie c ON c.id = p.categorie_id
                JOIN users u ON u.id = p.user_id
                WHERE p.id = ?
                AND p.deleted_at IS NULL
                AND p.statut = ?';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([$id, 'disponible']);
        $produit = $stmt->fetch();

        return $produit ?: null;
    }
        // Trouver un produit appartenant au propriétaire connecté
    public function trouverPourGestion(int $id, int $userId): ?array
    {
        $sql = 'SELECT *
                FROM produit
                WHERE id = ?
                AND user_id = ?
                AND deleted_at IS NULL';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([$id, $userId]);

        return $stmt->fetch() ?: null;
    }

    // Vérifier que la catégorie existe
    public function categorieExiste(int $id): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT 1 FROM categorie WHERE id = ?'
        );

        $stmt->execute([$id]);

        return (bool) $stmt->fetchColumn();
    }

    // Modifier un produit
    public function modifier(int $id, int $userId, array $d): bool
    {
        $sql = 'UPDATE produit
                SET categorie_id = ?,
                    titre = ?,
                    description = ?,
                    adresse = ?,
                    ville = ?,
                    prix = ?,
                    unite_prix = ?,
                    statut = ?,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
                AND user_id = ?
                AND deleted_at IS NULL';

        $stmt = Database::pdo()->prepare($sql);

        $stmt->execute([
            $d['categorie_id'],
            $d['titre'],
            $d['description'],
            $d['adresse'],
            $d['ville'],
            $d['prix'],
            $d['unite_prix'],
            $d['statut'],
            $id,
            $userId
        ]);

        return $stmt->rowCount() > 0;
    }

    // Mettre un produit à la corbeille
    public function mettreALaCorbeille(int $id, int $userId): ?string
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $lecture = $pdo->prepare(
                'SELECT titre FROM produit WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
            );
            $lecture->execute([$id, $userId]);
            $titre = $lecture->fetchColumn();
            if ($titre === false) {
                $pdo->rollBack();
                return null;
            }

            $pdo->prepare(
                'UPDATE produit SET deleted_at = CURRENT_TIMESTAMP
                 WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
            )->execute([$id, $userId]);
            AuditLogModel::enregistrer($userId, 'produit_supprime_logiquement', 'produit', $id, null, null, $pdo);
            $pdo->commit();
            return (string) $titre;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
