<h1>Mot de passe oublié</h1>
<p>Indiquez l’adresse e-mail associée à votre compte.</p>

<?php if ($message !== null): ?>
    <div class="flash flash-succes" role="status"><?= e($message) ?></div>
<?php endif; ?>

<?php if ($erreurs): ?>
    <div class="flash flash-erreur" role="alert">
        <strong>Erreur :</strong> corrigez le champ indiqué ci-dessous.
    </div>
<?php endif; ?>

<form method="post" action="/mot-de-passe-oublie" class="formulaire" data-prevent-double-submit>
    <?= csrfField() ?>
    <div class="<?= isset($erreurs['email']) ? 'champ champ-erreur' : 'champ' ?>">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" maxlength="150" required autocomplete="email"
               aria-invalid="<?= isset($erreurs['email']) ? 'true' : 'false' ?>"
               value="<?= e($anciens['email'] ?? '') ?>">
        <?php if (isset($erreurs['email'])): ?>
            <p class="erreur" role="alert"><?= e($erreurs['email']) ?></p>
        <?php endif; ?>
    </div>
    <button type="submit" class="bouton">Préparer le lien</button>
    <a href="/connexion">Retour à la connexion</a>
</form>
