<?php
require __DIR__ . '/../vendor/autoload.php';

require __DIR__ . '/../app/utils/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('GET /', function () {
    Flight::render('pages/home', ['titre' => 'Accueil']);
});

Flight::start();