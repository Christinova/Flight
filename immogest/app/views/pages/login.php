<h1>Connexion</h1>

<?php if ($erreur): ?>
    <div class="flash flash-erreur" role="alert">
        <strong>Erreur :</strong> <?= e($erreur) ?>
    </div>
<?php endif; ?>

<form method="post" action="/connexion" class="formulaire"
      onsubmit="this.querySelector('button').disabled = true;">
    <?= csrfField() ?>
    <?= csrfField() ?>

    <div class="champ">
        <label for="email">Adresse e-mail</label>
        <input type="text" inputmode="email" id="email" name="email" maxlength="150" required
               autocomplete="email" value="<?= e($anciens['email'] ?? '@gmail.com') ?>"
               onfocus="var i=this;setTimeout(function(){if(i.value==='@gmail.com'){i.setSelectionRange(0,0);}},0);">
    </div>

    <div class="champ">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required
               autocomplete="current-password">
    </div>

    <button type="submit" class="bouton">Se connecter</button>
    <a href="/inscription">Pas encore de compte ?</a>
</form>
