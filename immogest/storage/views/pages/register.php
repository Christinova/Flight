<h1>Créer un compte</h1>

<?php $classe = fn(string $cle): string => isset($erreurs[$cle]) ? 'champ champ-erreur' : 'champ'; ?>
<?php if ($erreurs): ?>
    <div class="flash flash-erreur" role="alert">
        <strong>Erreur :</strong> le formulaire contient <?= count($erreurs) ?> erreur(s), corrigez-les ci-dessous.
    </div>
<?php endif; ?>

<form method="post" action="/inscription" class="formulaire" data-prevent-double-submit>
    <?= csrfField() ?>

    <div class="<?= $classe('nom') ?>">
        <label for="nom">Nom complet</label>
        <input type="text" id="nom" name="nom" minlength="2" maxlength="100" required
               aria-invalid="<?= isset($erreurs['nom']) ? 'true' : 'false' ?>"
               aria-describedby="<?= isset($erreurs['nom']) ? 'erreur-nom' : '' ?>"
               autocomplete="name" value="<?= e($anciens['nom'] ?? '') ?>">
        <?php if (isset($erreurs['nom'])): ?><p class="erreur" id="erreur-nom" role="alert"><?= e($erreurs['nom']) ?></p><?php endif; ?>
    </div>

    <div class="<?= $classe('email') ?>">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" maxlength="150" required
               aria-invalid="<?= isset($erreurs['email']) ? 'true' : 'false' ?>"
               aria-describedby="<?= isset($erreurs['email']) ? 'erreur-email' : '' ?>"
               autocomplete="email" value="<?= e($anciens['email'] ?? '') ?>">
        <?php if (isset($erreurs['email'])): ?><p class="erreur" id="erreur-email" role="alert"><?= e($erreurs['email']) ?></p><?php endif; ?>
    </div>

    <div class="<?= $classe('mot_de_passe') ?>">
        <label for="mot_de_passe">Mot de passe (8 caractères minimum, 72 octets maximum)</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" maxlength="72" required
               aria-invalid="<?= isset($erreurs['mot_de_passe']) ? 'true' : 'false' ?>"
               aria-describedby="<?= isset($erreurs['mot_de_passe']) ? 'erreur-mot-de-passe' : '' ?>"
               autocomplete="new-password">
        <?php if (isset($erreurs['mot_de_passe'])): ?><p class="erreur" id="erreur-mot-de-passe" role="alert"><?= e($erreurs['mot_de_passe']) ?></p><?php endif; ?>
    </div>

    <div class="<?= $classe('confirmation') ?>">
        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" minlength="8" maxlength="72" required
               aria-invalid="<?= isset($erreurs['confirmation']) ? 'true' : 'false' ?>"
               aria-describedby="<?= isset($erreurs['confirmation']) ? 'erreur-confirmation' : '' ?>"
               autocomplete="new-password">
        <?php if (isset($erreurs['confirmation'])): ?><p class="erreur" id="erreur-confirmation" role="alert"><?= e($erreurs['confirmation']) ?></p><?php endif; ?>
    </div>

    <button type="submit" class="bouton">Créer mon compte</button>
    <a href="/">Annuler</a>
</form>
