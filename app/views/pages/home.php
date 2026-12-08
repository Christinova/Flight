<h1>Bienvenue sur ImmoGest</h1>
<p>Gérez vos biens immobiliers : suivi des prix, des statuts et du parc.</p>
<?php if (currentRole() === null): ?>
    <p><a class="bouton" href="/inscription">Créer un compte</a>
       <a class="bouton secondaire" href="/connexion">Se connecter</a></p>
<?php else: ?>
    <p><a class="bouton" href="/biens">Voir mes biens</a></p>
<?php endif; ?>
