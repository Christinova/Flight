<?php require __DIR__ . '/../include/header.php'; ?>

<h1>Bienvenue sur ImmoGest</h1>
<p>Votre application de gestion immobilière est prête.</p>
<?php if (!isset($_SESSION['user'])): ?>
    <p><a href="/inscription">Créer un compte</a> ou <a href="/connexion">se connecter</a>.</p>
<?php else: ?>
    <p><a href="/profil">Consulter mon profil</a></p>
<?php endif; ?>

<?php require __DIR__ . '/../include/footer.php'; ?>
