<p><a href="/commandes">&larr; Retour aux commandes</a></p>
<h1><?= e($titre) ?></h1>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger" role="alert">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="formulaire" action="<?= e($action) ?>" method="post"
      data-prevent-double-submit <?= $requestKey !== null ? 'data-network-resilient' : '' ?>>
    <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
    <?php if ($requestKey !== null): ?><input type="hidden" name="_request_key" value="<?= e($requestKey) ?>"><?php endif; ?>
    <?php $returnUrl = $action === '/commandes/nouveau' ? '/commandes' : substr($action, 0, -strlen('/modifier')); ?>

    <h2>Lignes de commande</h2>
    <?php if (str_starts_with($action, '/commandes/') && $action !== '/commandes/nouveau'): ?>
        <p>Les lignes vides seront retirées. Le prix historique est conservé si vous gardez le même bien.</p>
    <?php endif; ?>
    <?php for ($i = 0, $lineCount = max(3, count($lines)); $i < $lineCount; $i++): ?>
        <?php $line = $lines[$i] ?? ['bien_id' => '', 'quantity' => 1]; ?>
        <div class="grille-formulaire">
            <input type="hidden" name="line_id[]" value="<?= (int) ($line['line_id'] ?? 0) ?: '' ?>">
            <div class="champ">
                <label for="bien_id_<?= $i ?>">Bien</label>
                <select id="bien_id_<?= $i ?>" name="bien_id[]">
                    <option value="">Choisir un bien</option>
                    <?php foreach ($biens as $bien): ?>
                        <option value="<?= (int) $bien['id'] ?>" <?= (string) $line['bien_id'] === (string) $bien['id'] ? 'selected' : '' ?>>
                            <?= e($bien['titre']) ?> - <?= number_format((float) $bien['prix'], 0, ',', ' ') ?> Ar
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="champ">
                <label for="quantity_<?= $i ?>">Quantité</label>
                <input id="quantity_<?= $i ?>" name="quantity[]" type="number" min="1" value="<?= (int) $line['quantity'] ?>">
            </div>
        </div>
    <?php endfor; ?>

    <div class="actions-formulaire">
        <button class="bouton" type="submit"><?= $action === '/commandes/nouveau' ? 'Créer la commande' : 'Valider la modification' ?></button>
        <a class="bouton secondaire" href="<?= e($returnUrl) ?>">Annuler</a>
    </div>
</form>
