<?php
$urlParams = [
    'q' => $filters['q'],
    'type' => $selectedType ?? '',
    'statut' => $filters['statut'],
    'tri' => $sort,
    'sens' => $direction,
];
$urlFor = static function (array $changes = []) use ($urlParams): string {
    return '/biens?' . http_build_query(array_merge($urlParams, $changes));
};
$sortUrl = static function (string $column) use ($sort, $direction, $urlFor): string {
    $nextDirection = $sort === $column && $direction === 'asc' ? 'desc' : 'asc';
    return $urlFor(['tri' => $column, 'sens' => $nextDirection, 'page' => 1]);
};
$statusLabels = [
    'disponible' => 'Disponible',
    'reserve' => 'Réservé',
    'vendu' => 'Vendu',
];
require __DIR__ . '/../include/header.php';
?>

<h1>Biens immobiliers</h1>
<p><a class="bouton" href="/biens/nouveau">Ajouter un bien</a></p>
<form class="filtres" action="/biens" method="get">
    <div class="champ">
        <label for="q">Recherche</label>
        <input id="q" name="q" type="search" value="<?= e($filters['q']) ?>" placeholder="Titre, ville ou adresse">
    </div>
    <div class="champ">
        <label for="type">Type</label>
        <select id="type" name="type">
            <option value="">Tous les types</option>
            <?php foreach ($types as $type): ?>
                <option value="<?= (int) $type['id'] ?>" <?= $selectedType === (int) $type['id'] ? 'selected' : '' ?>>
                    <?= e($type['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="champ">
        <label for="statut">Statut</label>
        <select id="statut" name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($statusLabels as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= $filters['statut'] === $value ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <input type="hidden" name="tri" value="<?= e($sort) ?>">
    <input type="hidden" name="sens" value="<?= e($direction) ?>">
    <button class="bouton" type="submit">Rechercher</button>
    <a class="bouton secondaire" href="/biens">Effacer les filtres</a>
</form>

<?php if ($total === 0): ?>
    <div class="vide">
        <p><?= $unfilteredTotal === 0
            ? 'Aucun bien n’est enregistré pour votre compte.'
            : 'Aucun résultat pour les critères choisis.' ?></p>
    </div>
<?php else: ?>
    <p class="compteur"><?= $total ?> bien<?= $total > 1 ? 's' : '' ?> trouvé<?= $total > 1 ? 's' : '' ?></p>
    <div class="table-defilante">
        <table class="tableau">
            <thead>
                <tr>
                    <th><a href="<?= e($sortUrl('titre')) ?>">Titre<?= $sort === 'titre' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                    <th><a href="<?= e($sortUrl('type')) ?>">Type<?= $sort === 'type' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                    <th><a href="<?= e($sortUrl('ville')) ?>">Ville<?= $sort === 'ville' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                    <th><a href="<?= e($sortUrl('statut')) ?>">Statut<?= $sort === 'statut' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                    <th><a href="<?= e($sortUrl('surface')) ?>">Surface<?= $sort === 'surface' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                    <th><a href="<?= e($sortUrl('prix')) ?>">Prix<?= $sort === 'prix' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($biens as $bien): ?>
                    <tr>
                        <td><a href="/biens/<?= (int) $bien['id'] ?>"><?= e($bien['titre']) ?></a></td>
                        <td><?= e($bien['type']) ?></td>
                        <td><?= e($bien['ville']) ?></td>
                        <td><span class="badge badge-<?= e($bien['statut']) ?>"><?= e($statusLabels[$bien['statut']] ?? $bien['statut']) ?></span></td>
                        <td><?= e(number_format((float) $bien['surface'], 1, ',', ' ')) ?> m²</td>
                        <td><?= e(formatPrice((float) $bien['prix'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
            <?php if ($page > 1): ?>
                <a href="<?= e($urlFor(['page' => $page - 1])) ?>">Précédent</a>
            <?php endif; ?>
            <span>Page <?= $page ?> sur <?= $totalPages ?></span>
            <?php if ($page < $totalPages): ?>
                <a href="<?= e($urlFor(['page' => $page + 1])) ?>">Suivant</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/../include/footer.php'; ?>
