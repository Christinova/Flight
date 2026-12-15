<?php
$urlTri = static function (string $colonne) use ($filtres): string {
    $sens = $filtres['tri'] === $colonne && $filtres['sens'] === 'asc' ? 'desc' : 'asc';
    return '/commandes?' . http_build_query([
        'q' => $filtres['q'],
        'statut' => $filtres['statut'],
        'tri' => $colonne,
        'sens' => $sens,
    ]);
};
?>
<h1>Commandes</h1>
<p><a class="bouton" href="/commandes/nouveau">Nouvelle commande</a></p>

<form method="get" action="/commandes" class="filtres">
    <div class="champ">
        <label for="q">Numéro ou client</label>
        <input type="search" id="q" name="q" maxlength="80" value="<?= e($filtres['q']) ?>"
               placeholder="Ex. 12 ou Rasoa">
    </div>
    <div class="champ">
        <label for="statut">Statut</label>
        <select id="statut" name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($statusLabels as $code => $libelle): ?>
                <option value="<?= e($code) ?>" <?= $filtres['statut'] === $code ? 'selected' : '' ?>><?= e($libelle) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <input type="hidden" name="tri" value="<?= e($filtres['tri']) ?>">
    <input type="hidden" name="sens" value="<?= e($filtres['sens']) ?>">
    <div>
        <button type="submit" class="bouton">Filtrer</button>
        <a class="bouton secondaire" href="/commandes">Réinitialiser</a>
    </div>
</form>

<?php if ($orders === []): ?>
    <p><?= $filtres['q'] !== '' || $filtres['statut'] !== '' ? 'Aucune commande ne correspond à ces filtres.' : 'Aucune commande pour le moment.' ?></p>
<?php else: ?>
    <div class="table-defilante">
        <table class="tableau">
            <thead>
                <tr>
                    <th><a href="<?= e($urlTri('id')) ?>">ID</a></th>
                    <th><a href="<?= e($urlTri('client')) ?>">Client</a></th>
                    <th><a href="<?= e($urlTri('statut')) ?>">Statut</a></th>
                    <th><a href="<?= e($urlTri('total')) ?>">Total</a></th>
                    <th><a href="<?= e($urlTri('date')) ?>">Date</a></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><a href="/commandes/<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></a></td>
                        <td><?= e($order['client']) ?></td>
                        <td><?= e($statusLabels[$order['status']] ?? $order['status']) ?></td>
                        <td><?= number_format((float) $order['total'], 0, ',', ' ') ?> Ar</td>
                        <td><?= e($order['created_at']) ?></td>
                        <td class="actions-commande">
                            <a class="bouton secondaire" href="/commandes/<?= (int) $order['id'] ?>">Voir</a>
                            <?php if ((int) $order['user_id'] === $userId && $order['status'] === 'draft'): ?>
                                <a class="bouton" href="/commandes/<?= (int) $order['id'] ?>/modifier">Modifier</a>
                            <?php endif; ?>
                            <?php if ($isAdmin && in_array($order['status'], ['draft', 'validated'], true)): ?>
                                <form action="/commandes/<?= (int) $order['id'] ?>/statut" method="post">
                                    <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                                    <button class="bouton secondaire" type="submit" name="status" value="cancelled">Annuler</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
