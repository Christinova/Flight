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
Flight::path(__DIR__ . '/../app/middlewares');

Flight::route('GET /', function () {
    Flight::render('pages/home', ['titre' => 'Accueil']);
})->addMiddleware([new AuthMiddleware(false)]);

$authController = new AuthController();

Flight::route('GET /inscription', [$authController, 'showRegister'])
    ->addMiddleware([new AuthMiddleware(false)]);
Flight::route('POST /inscription', [$authController, 'register'])
    ->addMiddleware([new AuthMiddleware(false)]);
Flight::route('GET /connexion', [$authController, 'showLogin'])
    ->addMiddleware([new AuthMiddleware(false)]);
Flight::route('POST /connexion', [$authController, 'login'])
    ->addMiddleware([new AuthMiddleware(false)]);
Flight::route('POST /deconnexion', [$authController, 'logout'])
    ->addMiddleware([new AuthMiddleware(false)]);

Flight::route('GET /profil', function () {
    Flight::render('pages/profile', ['titre' => 'Mon profil']);
})->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /biens', [new BienController(), 'index'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('GET /biens/@id:[0-9]+', [new BienDetailController(), 'show'])
    ->addMiddleware([new AuthMiddleware()]);

$bienEditionController = new BienEditionController();
Flight::route('GET /biens/nouveau', [$bienEditionController, 'form'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /biens/nouveau', [$bienEditionController, 'save'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('GET /biens/@id:[0-9]+/modifier', [$bienEditionController, 'form'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /biens/@id:[0-9]+/modifier', [$bienEditionController, 'save'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /utilisateurs', function () {
    Flight::render('pages/utilisateurs', [
        'titre' => 'Utilisateurs',
        'users' => UserModel::all(),
    ]);
})->addMiddleware([new AuthMiddleware(), new RoleMiddleware('admin')]);

Flight::start();