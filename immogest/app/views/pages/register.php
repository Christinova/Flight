<?php require __DIR__ . '/../include/header.php'; ?>

<h1>Créer un compte</h1>
<form class="formulaire" action="/inscription" method="post">
    <div class="champ">
        <label for="nom">Nom</label>
        <input id="nom" name="nom" type="text" maxlength="100" autocomplete="name" required>
    </div>
    <div class="champ">
        <label for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" maxlength="254" autocomplete="email" required>
    </div>
    <div class="champ">
        <label for="mot_de_passe">Mot de passe</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
    </div>
    <div class="champ">
        <label for="confirmation">Confirmer le mot de passe</label>
        <input id="confirmation" name="confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
    </div>
    <button class="bouton" type="submit">Créer mon compte</button>
</form>
<p>Déjà inscrit ? <a href="/connexion">Se connecter</a></p>

<?php require __DIR__ . '/../include/footer.php'; ?>
