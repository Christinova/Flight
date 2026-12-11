<?php
class BienModel
{
    public const STATUTS = [
        'disponible' => 'Disponible',
        'reserve'    => 'Réservé',
        'vendu'      => 'Vendu',
    ];

    public const TRIS = [
        'titre'   => 'b.titre',
        'type'    => 't.nom',
        'ville'   => 'b.ville',
        'surface' => 'b.surface',
        'prix'    => 'b.prix',
        'statut'  => 'b.statut',
        'date'    => 'b.created_at',
    ];

    public function types(): array
    {
        return Database::pdo()
            ->query('SELECT id, nom FROM types_bien ORDER BY nom')
            ->fetchAll();
    }

    private function conditions(array $f, ?int $userId): array
    {
        $sql = ' WHERE b.deleted_at IS NULL';
        $params = [];

        if ($userId !== null) {
            $sql .= ' AND b.user_id = ?';
            $params[] = $userId;
        }

        if ($f['q'] !== '') {
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            $sql .= " AND (b.titre LIKE ? ESCAPE '\\' OR b.ville LIKE ? ESCAPE '\\' OR b.adresse LIKE ? ESCAPE '\\')";
            array_push($params, $like, $like, $like);
        }

        if ($f['type'] > 0) {
            $sql .= ' AND b.type_id = ?';
            $params[] = $f['type'];
        }

        if ($f['statut'] !== '') {
            $sql .= ' AND b.statut = ?';
            $params[] = $f['statut'];
        }

        return [$sql, $params];
    }

    public function compter(array $f, ?int $userId): int
    {
        [$where, $params] = $this->conditions($f, $userId);
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM biens b' . $where);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function lister(array $f, ?int $userId, int $page, int $parPage): array
    {
        [$where, $params] = $this->conditions($f, $userId);

        $colonne = self::TRIS[$f['tri']];
        $sens = $f['sens'] === 'desc' ? 'DESC' : 'ASC';
        $limite = max(1, $parPage);
        $decalage = (max(1, $page) - 1) * $limite;

        $sql = 'SELECT b.*, t.nom AS type_nom, u.nom AS agent_nom
                FROM biens b
                JOIN types_bien t ON t.id = b.type_id
                JOIN users u ON u.id = b.user_id'
             . $where
             . " ORDER BY $colonne $sens, b.id DESC LIMIT $limite OFFSET $decalage";

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function trouver(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT b.*, t.nom AS type_nom
             FROM biens b JOIN types_bien t ON t.id = b.type_id
             WHERE b.id = ? AND b.deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function typeExiste(int $id): bool
    {
        $stmt = Database::pdo()->prepare('SELECT 1 FROM types_bien WHERE id = ?');
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    public function creer(array $d, int $userId, ?string $requestKey = null): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            if ($requestKey !== null) {
                $existingId = IdempotencyModel::ressourceDejaCreee(
                    $pdo,
                    $userId,
                    'bien:create',
                    $requestKey
                );
                if ($existingId !== null) {
                    $pdo->commit();
                    return $existingId;
                }
            }

            $stmt = $pdo->prepare(
                'INSERT INTO biens (user_id, type_id, titre, adresse, ville, surface, prix, statut)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId, $d['type_id'], $d['titre'], $d['adresse'],
                $d['ville'], $d['surface'], $d['prix'], $d['statut'],
            ]);
            $id = (int) $pdo->lastInsertId();
            $this->noterStatut($id, null, $d['statut'], $userId);
            if ($requestKey !== null) {
                IdempotencyModel::memoriser($pdo, $userId, 'bien:create', $requestKey, $id);
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function modifier(int $id, int $userId, array $d): bool
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $lecture = $pdo->prepare(
                'SELECT statut FROM biens WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
            );
            $lecture->execute([$id, $userId]);
            $ancienStatut = $lecture->fetchColumn();

            if ($ancienStatut === false) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                'UPDATE biens
                 SET type_id = ?, titre = ?, adresse = ?, ville = ?, surface = ?, prix = ?, statut = ?,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
            );
            $stmt->execute([
                $d['type_id'], $d['titre'], $d['adresse'], $d['ville'],
                $d['surface'], $d['prix'], $d['statut'], $id, $userId,
            ]);

            if ($ancienStatut !== $d['statut']) {
                $this->noterStatut($id, $ancienStatut, $d['statut'], $userId);
            }

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private function noterStatut(int $bienId, ?string $ancien, string $nouveau, int $userId): void
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO historique_statuts (bien_id, ancien_statut, nouveau_statut, user_id)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$bienId, $ancien, $nouveau, $userId]);
    }

    public function trouverDetail(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT b.*, t.nom AS type_nom, u.nom AS agent_nom
             FROM biens b
             JOIN types_bien t ON t.id = b.type_id
             JOIN users u ON u.id = b.user_id
             WHERE b.id = ? AND b.deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function historique(int $bienId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT h.ancien_statut, h.nouveau_statut, h.created_at, u.nom AS auteur
             FROM historique_statuts h
             JOIN users u ON u.id = h.user_id
             WHERE h.bien_id = ?
             ORDER BY h.id DESC'
        );
        $stmt->execute([$bienId]);
        return $stmt->fetchAll();
    }

    private function transaction(callable $travail)
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $resultat = $travail($pdo);
            $pdo->commit();
            return $resultat;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function trouverPourSuppression(int $id, int $userId, bool $dansCorbeille): ?array
    {
        $etat = $dansCorbeille ? 'IS NOT NULL' : 'IS NULL';
        $stmt = Database::pdo()->prepare(
            "SELECT id, titre, ville FROM biens WHERE id = ? AND user_id = ? AND deleted_at $etat"
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function mettreALaCorbeille(int $id, int $userId): ?string
    {
        return $this->transaction(function (PDO $pdo) use ($id, $userId) {
            $lecture = $pdo->prepare(
                'SELECT titre FROM biens WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
            );
            $lecture->execute([$id, $userId]);
            $titre = $lecture->fetchColumn();
            if ($titre === false) {
                return null;
            }

            $pdo->prepare(
                'UPDATE biens SET deleted_at = CURRENT_TIMESTAMP
                 WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
            )->execute([$id, $userId]);

            JournalModel::noter($userId, 'bien_supprime', $id, $titre);
            AuditLogModel::enregistrer($userId, 'bien_supprime_logiquement', 'bien', $id, null, null, $pdo);
            return $titre;
        });
    }

    public function restaurer(int $id, int $userId): ?string
    {
        return $this->transaction(function (PDO $pdo) use ($id, $userId) {
            $lecture = $pdo->prepare(
                'SELECT titre FROM biens WHERE id = ? AND user_id = ? AND deleted_at IS NOT NULL'
            );
            $lecture->execute([$id, $userId]);
            $titre = $lecture->fetchColumn();
            if ($titre === false) {
                return null;
            }

            $pdo->prepare(
                'UPDATE biens SET deleted_at = NULL
                 WHERE id = ? AND user_id = ? AND deleted_at IS NOT NULL'
            )->execute([$id, $userId]);

            JournalModel::noter($userId, 'bien_restaure', $id, $titre);
            AuditLogModel::enregistrer($userId, 'bien_restaure', 'bien', $id, null, null, $pdo);
            return $titre;
        });
    }

    // Un bien présent dans une commande doit rester disponible pour son historique.
    public function estCommande(int $id): bool
    {
        $stmt = Database::pdo()->prepare('SELECT 1 FROM order_lines WHERE bien_id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() !== false;
    }

    public function supprimerDefinitivement(int $id, int $userId): ?string
    {
        return $this->transaction(function (PDO $pdo) use ($id, $userId) {
            $lecture = $pdo->prepare(
                'SELECT titre FROM biens WHERE id = ? AND user_id = ? AND deleted_at IS NOT NULL'
            );
            $lecture->execute([$id, $userId]);
            $titre = $lecture->fetchColumn();
            if ($titre === false) {
                return null;
            }

            $pdo->prepare('DELETE FROM historique_statuts WHERE bien_id = ?')->execute([$id]);
            $pdo->prepare(
                'DELETE FROM biens WHERE id = ? AND user_id = ? AND deleted_at IS NOT NULL'
            )->execute([$id, $userId]);

            JournalModel::noter($userId, 'bien_supprime_definitivement', $id, $titre);
            AuditLogModel::enregistrer($userId, 'bien_supprime_definitivement', 'bien', $id, null, null, $pdo);
            return $titre;
        });
    }

    public function corbeille(int $userId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT b.id, b.titre, b.ville, b.statut, b.deleted_at, t.nom AS type_nom
             FROM biens b JOIN types_bien t ON t.id = b.type_id
             WHERE b.user_id = ? AND b.deleted_at IS NOT NULL
             ORDER BY b.deleted_at DESC, b.id DESC
             LIMIT 100'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function compterCorbeille(int $userId): int
    {
        $stmt = Database::pdo()->prepare(
            'SELECT COUNT(*) FROM biens WHERE user_id = ? AND deleted_at IS NOT NULL'
        );
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
}
