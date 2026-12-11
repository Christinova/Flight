<h1>Connexion</h1>

<?php
$erreurs = $erreurs ?? [];
$classe = fn(string $cle): string => isset($erreurs[$cle]) ? 'champ champ-erreur' : 'champ';
?>
<form method="post" action="/connexion" class="formulaire" data-prevent-double-submit>
    <?= csrfField() ?>

    <div class="<?= $classe('email') ?>">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" maxlength="150" required
               aria-invalid="<?= isset($erreurs['email']) ? 'true' : 'false' ?>"
               aria-describedby="<?= isset($erreurs['email']) ? 'erreur-email' : '' ?>"
               autocomplete="email" value="<?= e($anciens['email'] ?? '') ?>">
        <?php if (isset($erreurs['email'])): ?><p class="erreur" id="erreur-email" role="alert"><?= e($erreurs['email']) ?></p><?php endif; ?>
    </div>

    <div class="<?= $classe('mot_de_passe') ?>">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" maxlength="72" required
               aria-invalid="<?= isset($erreurs['mot_de_passe']) ? 'true' : 'false' ?>"
               aria-describedby="<?= isset($erreurs['mot_de_passe']) ? 'erreur-mot-de-passe' : '' ?>"
               autocomplete="current-password">
        <?php if (isset($erreurs['mot_de_passe'])): ?><p class="erreur" id="erreur-mot-de-passe" role="alert"><?= e($erreurs['mot_de_passe']) ?></p><?php endif; ?>
    </div>

    <button type="submit" class="bouton">Se connecter</button>
    <a href="/mot-de-passe-oublie">Mot de passe oublié ?</a>
    <a href="/inscription">Pas encore de compte ?</a>
</form>
