<?php
require __DIR__ . '/../vendor/autoload.php';

require __DIR__ . '/../app/utils/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::path(__DIR__ . '/../app/models');
Flight::path(__DIR__ . '/../app/controllers');

Flight::route('GET /', function () {
    Flight::render('pages/home', ['titre' => 'Accueil']);
});

$authController = new AuthController();

Flight::route('GET /inscription', [$authController, 'showRegister']);
Flight::route('POST /inscription', [$authController, 'register']);
Flight::route('GET /connexion', [$authController, 'showLogin']);
Flight::route('POST /connexion', [$authController, 'login']);
Flight::route('POST /deconnexion', [$authController, 'logout']);

Flight::start();