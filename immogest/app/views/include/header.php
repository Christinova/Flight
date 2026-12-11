<!DOCTYPE html>
<html lang="<?= e(langueCourante()) ?>">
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
                    <a href="/verification"><?= e(t('nav.verify_email')) ?></a>
                <?php else: ?>
                    <a href="/tableau-de-bord"><?= e(t('nav.dashboard')) ?></a>
                    <a href="/produits"><?= e(t('nav.location')) ?></a>
                    <a href="/commandes"><?= e(t('nav.orders')) ?></a>
                    <a href="/profil"><?= e(t('nav.profile')) ?></a>
                    <a href="/biens"><?= e(t('nav.properties')) ?></a>
                    <a href="/corbeille"><?= e(t('nav.trash')) ?></a>
                    <a href="/preferences"><?= e(t('nav.preferences')) ?></a>
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                        <a href="/utilisateurs"><?= e(t('nav.users')) ?></a>
                        <a href="/admin/journal"><?= e(t('nav.audit')) ?></a>
                    <?php endif; ?>
                <?php endif; ?>
                <form action="/deconnexion" method="post">
                    <?= csrfField() ?>
                    <button class="lien-navigation" type="submit"><?= e(t('nav.logout')) ?></button>
                </form>
            <?php else: ?>
                <a href="/connexion"><?= e(t('nav.login')) ?></a>
                <a href="/inscription"><?= e(t('nav.register')) ?></a>
            <?php endif; ?>
        </nav>
    </nav>
</header>
<main>
