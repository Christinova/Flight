<h1>Créer un compte</h1>

<?php if ($erreurs): ?>
    <div class="flash flash-erreur" role="alert">
        <strong>Erreur :</strong> le formulaire contient <?= count($erreurs) ?> erreur(s), corrigez-les ci-dessous.
    </div>
<?php endif; ?>

<form method="post" action="/inscription" class="formulaire"
      onsubmit="this.querySelector('button').disabled = true;">
    <?= csrfField() ?>
    <?= csrfField() ?>

    <div class="champ">
        <label for="nom">Nom complet</label>
        <input type="text" id="nom" name="nom" maxlength="100" required
               autocomplete="name" value="<?= e($anciens['nom'] ?? '') ?>">
        <?php if (isset($erreurs['nom'])): ?><p class="erreur"><?= e($erreurs['nom']) ?></p><?php endif; ?>
    </div>

    <div class="champ">
        <label for="email">Adresse e-mail</label>
        <input type="text" inputmode="email" id="email" name="email" maxlength="150" required
               autocomplete="email" value="<?= e($anciens['email'] ?? '@gmail.com') ?>"
               onfocus="var i=this;setTimeout(function(){if(i.value==='@gmail.com'){i.setSelectionRange(0,0);}},0);">
        <?php if (isset($erreurs['email'])): ?><p class="erreur"><?= e($erreurs['email']) ?></p><?php endif; ?>
    </div>

    <div class="champ">
        <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required
               autocomplete="new-password">
        <?php if (isset($erreurs['mot_de_passe'])): ?><p class="erreur"><?= e($erreurs['mot_de_passe']) ?></p><?php endif; ?>
    </div>

    <div class="champ">
        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" required
               autocomplete="new-password">
        <?php if (isset($erreurs['confirmation'])): ?><p class="erreur"><?= e($erreurs['confirmation']) ?></p><?php endif; ?>
    </div>

    <button type="submit" class="bouton">Créer mon compte</button>
    <a href="/">Annuler</a>
</form>
