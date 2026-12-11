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
        <ul>
            <?php if (currentRole() === null): ?>
                <li><a href="/connexion">Connexion</a></li>
                <li><a href="/inscription">Inscription</a></li>
            <?php else: ?>
                <?php if (empty($_SESSION['user']['email_verified_at'])): ?>
                    <li><a href="/verification">Vérifier mon e-mail</a></li>
                <?php else: ?>
                    <li><a href="/tableau-de-bord">Tableau de bord</a></li>
                    <li><a href="/produits">Location</a></li>
                    <li><a href="/profil">Profil</a></li>
                    <li><a href="/biens">Gestion bien</a></li>
                    <li><a href="/corbeille">Corbeille</a></li>
                    <?php if (currentRole() === 'admin'): ?>
                        <li><a href="/utilisateurs">Utilisateurs</a></li>
                    <?php endif; ?>
                <?php endif; ?>
                <li><a href="/deconnexion">Déconnexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main>
