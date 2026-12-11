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
        <a class="logo" href="/" aria-label="ImmoGest, accueil">
            <svg class="logo-mark" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
                <path d="M4 14.5 16 5l12 9.5M7.5 13v14h17V13M13 27v-8h6v8" />
            </svg>
            <span>ImmoGest</span>
        </a>
        <ul>
            <?php if (currentRole() === null): ?>
                <li><a href="/connexion">Connexion</a></li>
                <li><a href="/inscription">Inscription</a></li>
            <?php else: ?>
                <li><a href="/produits">Location</a></li>
                <li><a href="/profil">Profil</a></li>
                <li><a href="/biens">Gestion bien</a></li>
                <li><a href="/commandes">Commandes</a></li>
                <li><a href="/corbeille">Corbeille</a></li>
                <?php if (currentRole() === 'admin'): ?>
                    <li><a href="/utilisateurs">Utilisateurs</a></li>
                <?php endif; ?>
                <li>
                    <form method="post" action="/deconnexion">
                        <?= csrfField() ?>
                        <button type="submit" class="bouton petit">Déconnexion</button>
                    </form>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main>
