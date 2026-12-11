<?php
// Garde : il faut être connecté, avec un compte qui existe et qui est actif
class AuthMiddleware
{
    public function before(array $params): void
    {
        $id = $_SESSION['user']['id'] ?? null;

        if ($id === null) {
            if (empty($_SESSION['flashes'])) {
                flash('erreur', 'Connectez-vous pour accéder à cette page.');
            }
            Flight::redirect('/connexion');
            exit;
        }

        // On relit le compte en base à chaque requête : un compte supprimé ou
        // désactivé perd l'accès tout de suite, et le rôle est toujours à jour.
        $user = (new UserModel())->findById((int) $id);
        if ($user === null || (int) $user['actif'] !== 1) {
            $_SESSION = [];
            session_regenerate_id(true);
            flash('erreur', 'Votre compte n\'est plus disponible.');
            Flight::redirect('/connexion');
            exit;
        }

        $_SESSION['user']['role'] = $user['role'];
        $_SESSION['user']['email'] = $user['email'];
        $_SESSION['user']['email_verified_at'] = $user['email_verified_at'] ?? null;
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $verificationAutorisee = in_array($path, ['/verification', '/verification/renvoyer'], true);
        if (empty($user['email_verified_at']) && !$verificationAutorisee) {
            flash('erreur', 'Vérifiez votre adresse e-mail pour accéder à cette fonction.');
            Flight::redirect('/verification');
            exit;
        }
    }
}
