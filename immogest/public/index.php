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
// Les détails techniques restent dans les journaux serveur, jamais dans la réponse publique.
Flight::set('flight.debug', false);
Flight::set('flight.log_errors', true);

require __DIR__ . '/../app/api/routes.php';

Flight::start();

