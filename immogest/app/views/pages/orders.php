<?php require __DIR__ . '/../include/header.php'; ?>

<h1>Commandes</h1>
<p><a class="bouton" href="/commandes/nouveau">Nouvelle commande</a></p>

<?php if ($orders === []): ?>
    <p>Aucune commande pour le moment.</p>
<?php else: ?>
    <div class="table-defilante">
        <table class="tableau">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Statut</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><a href="/commandes/<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></a></td>
                        <td><?= e($order['client']) ?></td>
                        <td><?= e($statusLabels[$order['status']] ?? $order['status']) ?></td>
                        <td><?= number_format((float) $order['total'], 2, ',', ' ') ?> €</td>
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

<?php require __DIR__ . '/../include/footer.php'; ?>
