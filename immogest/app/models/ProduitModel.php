<?php

class ProduitModel
{
    public function categories(): array
    {
        $sql = 'SELECT id, nom FROM categorie ORDER BY nom';

        return Database::pdo()->query($sql)->fetchAll();
    }

    public function lister(string $recherche = '', int $categorieId = 0): array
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
}