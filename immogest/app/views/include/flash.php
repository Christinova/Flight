<?php foreach (pullFlashes() as $flash): ?>
    <div class="flash flash-<?= e($flash['type']) ?>" role="status">
        <strong><?= $flash['type'] === 'succes' ? 'Succès :' : 'Erreur :' ?></strong>
        <?= e($flash['message']) ?>
    </div>
<?php endforeach; ?>
