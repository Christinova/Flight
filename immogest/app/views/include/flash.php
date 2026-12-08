<?php if ($flashMessage = getFlash()): ?>
    <div class="alert alert-<?= e($flashMessage['type']) ?>" role="status">
        <?= e($flashMessage['message']) ?>
    </div>
<?php endif; ?>
