<?php
session_start();

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers/functions.php';

// Accueil
Flight::route('GET /', function () {
    render('home', ['titre' => 'Accueil']);
});

// Page 404
Flight::map('notFound', function () {
    render('404', ['titre' => 'Page introuvable'], 404);
});

Flight::start();
