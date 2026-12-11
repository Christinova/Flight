<?php
if (PHP_SAPI === 'cli-server') {
    $cheminDemande = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
    $fichier = realpath(__DIR__ . $cheminDemande);
    if ($fichier !== false && str_starts_with($fichier, __DIR__ . DIRECTORY_SEPARATOR) && is_file($fichier)) {
        return false;
    }
}

// Cookie de session : inaccessible au JavaScript, non envoyé depuis un autre site
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/utils/functions.php';
require __DIR__ . '/../app/utils/http.php';

// Expiration de la session après 30 minutes d'inactivité
$delaiInactivite = 1800;
if (isset($_SESSION['user'])) {
    if (time() - ($_SESSION['derniere_activite'] ?? 0) > $delaiInactivite) {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('erreur', 'Votre session a expiré. Veuillez vous reconnecter.');
    } else {
        $_SESSION['derniere_activite'] = time();
    }
}

// Protège toutes les actions POST contre les soumissions intersites.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !csrfValide()) {
    flash('erreur', 'Formulaire expiré ou invalide. Rechargez la page et recommencez.');
    render('403', ['titre' => 'Accès refusé'], 403);
    Flight::response()->send();
    exit;
}

// Chargement automatique des classes (un fichier = une classe)
Flight::path(__DIR__ . '/../app/models');
Flight::path(__DIR__ . '/../app/controllers');
Flight::path(__DIR__ . '/../app/middlewares');
Flight::set('flight.views.path', __DIR__ . '/../app/views');
if (isset($_SESSION['user']['id'])) {
    $preferences = (new UserPreferenceModel())->trouver((int) $_SESSION['user']['id']);
    $_SESSION['locale'] = $preferences['language'];
    $_SESSION['notifications_enabled'] = (int) $preferences['notifications_enabled'];
}
// Les détails techniques restent dans les journaux serveur, jamais dans la réponse publique.
Flight::set('flight.debug', false);
Flight::set('flight.log_errors', true);

// ---------- Pages publiques ----------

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
    ->addMiddleware([new AuthMiddleware(), new RoleMiddleware('admin')]);

Flight::route('POST /biens/@id:[0-9]+/supprimer-definitivement', [new BienSuppressionController(), 'supprimerDefinitif'])
    ->addMiddleware([new AuthMiddleware(), new RoleMiddleware('admin')]);

Flight::route('GET /tableau-de-bord', [new DashboardController(), 'index'])
    ->addMiddleware([new AuthMiddleware()]);

Flight::route('GET /profil', [new ProfileController(), 'show'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /profil', [new ProfileController(), 'updateDetails'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /profil/mot-de-passe', [new ProfileController(), 'changePassword'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('GET /preferences', [new UserPreferenceController(), 'show'])
    ->addMiddleware([new AuthMiddleware()]);
Flight::route('POST /preferences', [new UserPreferenceController(), 'update'])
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
    render('404', ['titre' => 'Page introuvable'], 404);
});

Flight::start();

