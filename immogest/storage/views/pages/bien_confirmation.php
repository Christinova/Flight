<?php $definitif = $mode === 'definitif'; ?>
<nav class="ariane" aria-label="Fil d'Ariane">
    <a href="/">Accueil</a> ›
    <?php if ($definitif): ?>
        <a href="/corbeille">Corbeille</a>
    <?php else: ?>
        <a href="<?= e($retourListe ?? '/biens') ?>">Mes biens</a>
    <?php endif; ?>
    › Confirmation
</nav>

<h1><?= e($titre) ?></h1>

<div class="confirmation" role="alertdialog" aria-labelledby="question">
    <p id="question">
        <strong><?= e($bien['titre']) ?></strong> (<?= e($bien['ville']) ?>)
    </p>
    <?php if ($definitif): ?>
        <p><strong>Attention : cette action est irréversible.</strong>
           Le bien et son historique de statuts seront effacés pour toujours.</p>
    <?php else: ?>
        <p>Le bien disparaîtra de votre liste. Vous pourrez le restaurer à tout moment depuis la corbeille.</p>
    <?php endif; ?>
    <form method="post" action="<?= e($action) ?>" data-prevent-double-submit data-loading-label="Traitement en cours…">
        <?= csrfField() ?>
        <?php if (!$definitif): ?><input type="hidden" name="retour" value="<?= e($retourListe ?? '/biens') ?>"><?php endif; ?>
        <button type="submit" class="bouton danger">
            <?= $definitif ? 'Supprimer définitivement' : 'Mettre à la corbeille' ?>
        </button>
        <a href="<?= e($retour) ?>">Annuler</a>
    </form>
</div>
