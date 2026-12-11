<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | ImmoGest</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header>
    <nav class="menu">
        <a class="logo" href="/">ImmoGest</a>
        <nav class="navigation">
            <?php if (isset($_SESSION['user'])): ?>
                <span><?= e($_SESSION['user']['nom']) ?></span>
                <?php if (empty($_SESSION['user']['email_verified_at'])): ?>
                    <a href="/verification">Vérifier mon e-mail</a>
                <?php else: ?>
                    <a href="/tableau-de-bord">Tableau de bord</a>
                    <a href="/produits">Location</a>
                    <a href="/commandes">Commandes</a>
                    <a href="/profil">Mon profil</a>
                    <a href="/biens">Biens</a>
                    <a href="/corbeille">Corbeille</a>
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                        <a href="/utilisateurs">Utilisateurs</a>
                        <a href="/admin/journal">Journal</a>
                    <?php endif; ?>
                <?php endif; ?>
                <form action="/deconnexion" method="post">
                    <?= csrfField() ?>
                    <button class="lien-navigation" type="submit">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="/connexion">Connexion</a>
                <a href="/inscription">Inscription</a>
            <?php endif; ?>
        </nav>
    </nav>
</header>
<main>
