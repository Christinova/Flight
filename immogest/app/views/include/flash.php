<?php foreach (pullFlashes() as $flash): ?>
    <div class="flash flash-<?= e($flash['type']) ?>" role="<?= $flash['type'] === 'erreur' ? 'alert' : 'status' ?>">
        <strong><?= $flash['type'] === 'succes' ? 'Succès :' : 'Erreur :' ?></strong>
        <?= e($flash['message']) ?>
    </div>
<?php endforeach; ?>
