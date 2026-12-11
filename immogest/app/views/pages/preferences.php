<nav class="ariane" aria-label="<?= e(t('nav.preferences')) ?>">
    <a href="/">ImmoGest</a> › <?= e(t('nav.preferences')) ?>
</nav>

<h1><?= e(t('preferences.title')) ?></h1>
<p><?= e(t('preferences.intro')) ?></p>

<?php if ($errors): ?>
    <div class="flash flash-erreur" role="alert">
        <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="/preferences" class="formulaire" data-prevent-double-submit>
    <?= csrfField() ?>

    <div class="champ <?= isset($errors['language']) ? 'champ-erreur' : '' ?>">
        <label for="language"><?= e(t('preferences.language')) ?></label>
        <select id="language" name="language" required aria-invalid="<?= isset($errors['language']) ? 'true' : 'false' ?>">
            <option value="fr" <?= $language === 'fr' ? 'selected' : '' ?>><?= e(t('preferences.french')) ?></option>
            <option value="en" <?= $language === 'en' ? 'selected' : '' ?>><?= e(t('preferences.english')) ?></option>
        </select>
    </div>

    <fieldset class="preferences-notifications">
        <legend><?= e(t('preferences.notifications')) ?></legend>
        <label for="notifications_enabled">
            <input type="checkbox" id="notifications_enabled" name="notifications_enabled" value="1" <?= $notificationsEnabled ? 'checked' : '' ?>>
            <?= e(t('preferences.notifications_enabled')) ?>
        </label>
        <p><?= e(t('preferences.notifications_help')) ?></p>
    </fieldset>

    <button type="submit" class="bouton"><?= e(t('common.save')) ?></button>
</form>
