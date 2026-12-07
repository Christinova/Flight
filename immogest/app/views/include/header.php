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
    </header>
    <main class="contenu">
        <?php require __DIR__ . '/flash.php'; ?>
