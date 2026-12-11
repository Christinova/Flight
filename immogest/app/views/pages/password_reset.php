<h1>Choisir un nouveau mot de passe</h1>

<?php if (isset($erreurs['jeton'])): ?>
    <div class="flash flash-erreur" role="alert">
        <p><?= e($erreurs['jeton']) ?></p>
        <a class="bouton secondaire" href="/mot-de-passe-oublie">Demander un nouveau lien</a>
    </div>
<?php else: ?>
    <?php if ($erreurs): ?>
        <div class="flash flash-erreur" role="alert">
            <strong>Erreur :</strong> corrigez les champs indiqués ci-dessous.
        </div>
    <?php endif; ?>

    <form method="post" action="/mot-de-passe/reinitialiser" class="formulaire" data-prevent-double-submit>
    <?= csrfField() ?>
        <input type="hidden" name="token" value="<?= e($jeton) ?>">
        <div class="<?= isset($erreurs['mot_de_passe']) ? 'champ champ-erreur' : 'champ' ?>">
            <label for="mot_de_passe">Nouveau mot de passe (8 caractères minimum)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" maxlength="72" required
                   autocomplete="new-password" aria-invalid="<?= isset($erreurs['mot_de_passe']) ? 'true' : 'false' ?>">
            <?php if (isset($erreurs['mot_de_passe'])): ?>
                <p class="erreur" role="alert"><?= e($erreurs['mot_de_passe']) ?></p>
            <?php endif; ?>
        </div>
        <div class="<?= isset($erreurs['confirmation']) ? 'champ champ-erreur' : 'champ' ?>">
            <label for="confirmation">Confirmer le nouveau mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" minlength="8" maxlength="72" required
                   autocomplete="new-password" aria-invalid="<?= isset($erreurs['confirmation']) ? 'true' : 'false' ?>">
            <?php if (isset($erreurs['confirmation'])): ?>
                <p class="erreur" role="alert"><?= e($erreurs['confirmation']) ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="bouton">Changer le mot de passe</button>
    </form>
<?php endif; ?>
