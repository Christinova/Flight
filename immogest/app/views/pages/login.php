<?php require __DIR__ . '/../include/header.php'; ?>

<h1>Connexion</h1>
<form class="formulaire" action="/connexion" method="post">
    <div class="champ">
        <label for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" autocomplete="email" required>
    </div>
    <div class="champ">
        <label for="mot_de_passe">Mot de passe</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" required>
    </div>
    <button class="bouton" type="submit">Se connecter</button>
</form>
<p>Pas encore de compte ? <a href="/inscription">Créer un compte</a></p>

<?php require __DIR__ . '/../include/footer.php'; ?>
