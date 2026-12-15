<?php
$queryFiltres = array_filter($filtres, static fn($valeur): bool => $valeur !== '');
$urlPage = static function (int $numero) use ($queryFiltres): string {
    return '/admin/journal?' . http_build_query($queryFiltres + ['page' => $numero]);
};
?>
<h1>Journal des actions sensibles</h1>
<p>Les mots de passe, jetons, adresses e-mail et adresses IP ne sont pas stockés dans ce journal.</p>

<form method="get" action="/admin/journal" class="filtres">
    <div class="champ">
        <label for="action">Action</label>
        <select id="action" name="action">
            <option value="">Toutes les actions</option>
            <?php foreach ($libellesActions as $code => $libelle): ?>
                <option value="<?= e($code) ?>" <?= $filtres['action'] === $code ? 'selected' : '' ?>>
                    <?= e($libelle) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="champ">
        <label for="user_id">Utilisateur associé</label>
        <select id="user_id" name="user_id">
            <option value="">Tous les utilisateurs</option>
            <?php foreach ($utilisateurs as $utilisateur): ?>
                <option value="<?= (int) $utilisateur['id'] ?>" <?= $filtres['user_id'] === (string) $utilisateur['id'] ? 'selected' : '' ?>>
                    <?= e($utilisateur['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="champ">
        <label for="date_debut">Du</label>
        <input type="date" id="date_debut" name="date_debut" value="<?= e($filtres['date_debut']) ?>">
    </div>
    <div class="champ">
        <label for="date_fin">Au</label>
        <input type="date" id="date_fin" name="date_fin" value="<?= e($filtres['date_fin']) ?>">
    </div>
    <div>
        <button class="bouton" type="submit">Filtrer</button>
        <a class="bouton secondaire" href="/admin/journal">Effacer</a>
    </div>
</form>

<p><?= (int) $total ?> événement(s) · page <?= (int) $page ?> sur <?= (int) $pages ?></p>

<?php if (!$lignes): ?>
    <section class="vide">
        <p><strong>Aucun événement trouvé.</strong></p>
        <p>Modifiez les filtres ou revenez à la liste complète du journal.</p>
        <a class="bouton secondaire" href="/admin/journal">Voir tous les événements</a>
    </section>
<?php else: ?>
    <div class="table-defilante">
        <table class="tableau">
            <thead>
                <tr>
                    <th scope="col">Date (UTC)</th>
                    <th scope="col">Action</th>
                    <th scope="col">Utilisateur associé</th>
                    <th scope="col">Élément</th>
                    <th scope="col">Changement de rôle</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <td><?= e($ligne['created_at']) ?></td>
                    <td><?= e($libellesActions[$ligne['action']] ?? $ligne['action']) ?></td>
                    <td><?= e($ligne['user_nom'] ?? 'Utilisateur inconnu ou supprimé') ?></td>
                    <td>
                        <?= e($ligne['entity_type'] ?? '—') ?>
                        <?= $ligne['entity_id'] !== null ? '#' . (int) $ligne['entity_id'] : '' ?>
                    </td>
                    <td>
                        <?php if ($ligne['action'] === 'role_modifie'): ?>
                            <?= e($ligne['old_role'] ?? '—') ?> → <?= e($ligne['new_role'] ?? '—') ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="Pagination du journal">
            <?php if ($page > 1): ?><a href="<?= e($urlPage($page - 1)) ?>">← Précédente</a><?php endif; ?>
            <?php if ($page < $pages): ?><a href="<?= e($urlPage($page + 1)) ?>">Suivante →</a><?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
