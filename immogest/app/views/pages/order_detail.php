<p><a href="/commandes">&larr; Retour aux commandes</a></p>
<h1><?= e($titre) ?></h1>

<dl>
    <dt>Client</dt>
    <dd><?= e($order['client']) ?></dd>
    <dt>Statut</dt>
    <dd><?= e($statusLabels[$order['status']] ?? $order['status']) ?></dd>
    <dt>Date de création</dt>
    <dd><?= e($order['created_at']) ?></dd>
</dl>

<h2>Lignes de commande</h2>
<div class="table-defilante">
    <table class="tableau">
        <thead>
            <tr>
                <th>Bien</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lines as $line): ?>
                <tr>
                    <td><?= e($line['bien_titre']) ?></td>
                    <td><?= (int) $line['quantity'] ?></td>
                    <td><?= number_format((float) $line['unit_price'], 0, ',', ' ') ?> Ar</td>
                    <td><?= number_format((float) $line['quantity'] * (float) $line['unit_price'], 0, ',', ' ') ?> Ar</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th><?= number_format((float) $order['total'], 0, ',', ' ') ?> Ar</th>
            </tr>
        </tfoot>
    </table>
</div>

<section class="historique" aria-labelledby="titre-historique-statut">
    <h2 id="titre-historique-statut">Historique des statuts</h2>
    <?php if ($statusHistory === []): ?>
        <p>Aucun changement de statut enregistré.</p>
    <?php else: ?>
        <ol>
            <?php foreach ($statusHistory as $change): ?>
                <li>
                    <?= e($statusLabels[$change['old_status']] ?? $change['old_status']) ?>
                    → <?= e($statusLabels[$change['new_status']] ?? $change['new_status']) ?>
                    <small><?= e($change['created_at']) ?> — <?= e($change['utilisateur']) ?></small>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>

<div class="actions-formulaire">
    <?php if ($canEdit): ?>
        <a class="bouton" href="/commandes/<?= (int) $order['id'] ?>/modifier">Modifier les lignes</a>
    <?php endif; ?>

    <?php if ($isAdmin && $nextStatuses !== []): ?>
        <form action="/commandes/<?= (int) $order['id'] ?>/statut" method="post">
            <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
            <?php foreach ($nextStatuses as $status): ?>
                <button class="bouton<?= $status === 'cancelled' ? ' secondaire' : '' ?>" type="submit" name="status" value="<?= e($status) ?>">
                    <?= $status === 'cancelled' ? 'Annuler la commande' : 'Marquer comme ' . strtolower($statusLabels[$status]) ?>
                </button>
            <?php endforeach; ?>
        </form>
    <?php endif; ?>
</div>
