<?php if ($flash = getFlash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="status">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
