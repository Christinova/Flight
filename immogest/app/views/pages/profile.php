<?php require __DIR__ . '/../include/header.php'; ?>

<h1>Mon profil</h1>
<dl>
    <dt>Nom</dt>
    <dd><?= e($_SESSION['user']['nom']) ?></dd>
    <dt>Adresse e-mail</dt>
    <dd><?= e($_SESSION['user']['email']) ?></dd>
    <dt>Rôle</dt>
    <dd><?= e($_SESSION['user']['role']) ?></dd>
</dl>

<?php require __DIR__ . '/../include/footer.php'; ?>
