<?php

require_once __DIR__ . '/v1/CommandeControllerV1.php';
require_once __DIR__ . '/Reponse.php';

Flight::route('GET /', function () {
    if (currentRole() === null) {
        Flight::redirect('/connexion');
        return;
    }

    if (empty($_SESSION['user']['email_verified_at'])) {
        Flight::redirect('/verification');
        return;
    }

    (new ProduitController())->index();
});
Flight::route('GET /produits', [new ProduitController(), 'index'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('GET /produits/@id:[0-9]+', [new ProduitController(), 'show'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('GET /inscription',  [new AuthController(), 'showRegister']);
Flight::route('POST /inscription', [new AuthController(), 'register']);
Flight::route('GET /connexion',    [new AuthController(), 'showLogin']);
Flight::route('POST /connexion',   [new AuthController(), 'login']);
Flight::route('GET /mot-de-passe-oublie', [new AuthController(), 'showForgotPassword']);
Flight::route('POST /mot-de-passe-oublie', [new AuthController(), 'requestPasswordReset']);
Flight::route('GET /mot-de-passe/reinitialiser', [new AuthController(), 'showResetPassword']);
Flight::route('POST /mot-de-passe/reinitialiser', [new AuthController(), 'resetPassword']);
Flight::route('GET /email/verifier', [new EmailVerificationController(), 'verify']);
Flight::route('GET /verification', [new EmailVerificationController(), 'show'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /verification/renvoyer', [new EmailVerificationController(), 'resend'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /deconnexion', [new AuthController(), 'logout']);

// ---------- Pages réservées aux personnes connectées ----------

Flight::route('GET /biens', [new BienController(), 'index'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /biens/nouveau', [new BienEditionController(), 'create'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('POST /biens', [new BienEditionController(), 'store'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /biens/@id:[0-9]+/modifier', [new BienEditionController(), 'edit'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('POST /biens/@id:[0-9]+/modifier', [new BienEditionController(), 'update'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /biens/@id:[0-9]+', [new BienDetailController(), 'show'])
    ->addMiddleware([new AuthMiddleware()]);

// ---------- Suppression, corbeille, restauration ----------

Flight::route('GET /biens/@id:[0-9]+/supprimer', [new BienSuppressionController(), 'confirmer'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('POST /biens/@id:[0-9]+/supprimer', [new BienSuppressionController(), 'supprimer'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /corbeille', [new BienSuppressionController(), 'corbeille'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('POST /biens/@id:[0-9]+/restaurer', [new BienSuppressionController(), 'restaurer'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /biens/@id:[0-9]+/supprimer-definitivement', [new BienSuppressionController(), 'confirmerDefinitif'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('POST /biens/@id:[0-9]+/supprimer-definitivement', [new BienSuppressionController(), 'supprimerDefinitif'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /tableau-de-bord', [new DashboardController(), 'index'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /profil', [new ProfileController(), 'show'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /profil', [new ProfileController(), 'updateDetails'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /profil/mot-de-passe', [new ProfileController(), 'changePassword'])
    ->addMiddleware([new AuthMiddleware()]);

// ---------- Commandes ----------

Flight::route('GET /commandes', [new OrderController(), 'index'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('GET /commandes/nouveau', [new OrderController(), 'form'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /commandes/nouveau', [new OrderController(), 'store'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('GET /commandes/@id:[0-9]+', [new OrderController(), 'show'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('GET /commandes/@id:[0-9]+/modifier', [new OrderController(), 'edit'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /commandes/@id:[0-9]+/modifier', [new OrderController(), 'update'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /commandes/@id:[0-9]+/statut', [new OrderController(), 'changeStatus'])
    ->addMiddleware([new AuthMiddleware(), new RoleMiddleware('admin')]);

// ---------- Pages réservées aux admins (connecté ET admin) ----------

Flight::route('GET /utilisateurs', function () {
    render('utilisateurs', [
        'titre' => 'Utilisateurs',
        'users' => (new UserModel())->all(),
    ]);
})->addMiddleware([new AuthMiddleware(), new RoleMiddleware('admin')]);

Flight::route('GET /admin/journal', [new AuditLogController(), 'index'])
    ->addMiddleware([new AuthMiddleware(), new RoleMiddleware('admin')]);

// ---------- Page 404 ----------

Flight::map('notFound', function () {
    $path = parse_url(Flight::request()->url, PHP_URL_PATH) ?? '/';

    if ($path === '/api' || str_starts_with($path, '/api/')) {
        Reponse::erreur('Route introuvable', 404);
        return;
    }

    render('404', ['titre' => 'Page introuvable'], 404);
});

// ---------- API v1 ----------

Flight::group('/api/v1', function (): void {
    Flight::route('GET /commandes', [CommandeControllerV1::class, 'lister'])
        ->addMiddleware([new AuthMiddleware()]);
    Flight::route('GET /commandes/@id:[0-9]+', [CommandeControllerV1::class, 'lire'])
        ->addMiddleware([new AuthMiddleware()]);
});
