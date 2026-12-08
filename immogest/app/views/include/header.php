<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? 'ImmoGest') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="logo" href="/">ImmoGest</a>
        <nav class="navigation">
            <?php if (isset($_SESSION['user'])): ?>
                <span><?= e($_SESSION['user']['nom']) ?></span>
                <a href="/profil">Mon profil</a>
                <a href="/biens">Biens</a>
                <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <a href="/utilisateurs">Utilisateurs</a>
                <?php endif; ?>
                <form action="/deconnexion" method="post">
                    <button class="lien-navigation" type="submit">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="/connexion">Connexion</a>
                <a href="/inscription">Inscription</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="contenu">
        <?php require __DIR__ . '/flash.php'; ?>
