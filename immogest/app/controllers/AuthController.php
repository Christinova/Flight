<?php

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/TentativeModel.php';

class AuthController
{
    public function showRegister(): void
    {
        Flight::render('pages/register', ['titre' => 'Créer un compte']);
    }

    public function register(): void
    {
        $nom = $_POST['nom'] ?? null;
        $email = $_POST['email'] ?? null;
        $password = $_POST['mot_de_passe'] ?? null;
        $confirmation = $_POST['confirmation'] ?? null;

        if (
            !is_string($nom)
            || !is_string($email)
            || !is_string($password)
            || !is_string($confirmation)
        ) {
            setFlash('danger', 'Veuillez remplir correctement le formulaire.');
            Flight::redirect('/inscription', 303);
            return;
        }

        $nom = trim($nom);
        $email = strtolower(trim($email));

        if ($nom === '' || strlen($nom) > 100) {
            setFlash('danger', 'Le nom est obligatoire et ne doit pas dépasser 100 caractères.');
            Flight::redirect('/inscription', 303);
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            setFlash('danger', 'Veuillez saisir une adresse e-mail valide.');
            Flight::redirect('/inscription', 303);
            return;
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            setFlash('danger', 'Le mot de passe doit contenir entre 8 et 72 octets.');
            Flight::redirect('/inscription', 303);
            return;
        }

        if ($password !== $confirmation) {
            setFlash('danger', 'Les deux mots de passe ne correspondent pas.');
            Flight::redirect('/inscription', 303);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        if ($passwordHash === false) {
            throw new RuntimeException('Impossible de hacher le mot de passe.');
        }

        if (!UserModel::create($nom, $email, $passwordHash)) {
            setFlash('danger', 'Un compte utilise déjà cette adresse e-mail.');
            Flight::redirect('/inscription', 303);
            return;
        }

        setFlash('success', 'Votre compte a été créé. Vous pouvez vous connecter.');
        Flight::redirect('/connexion', 303);
    }

    public function showLogin(): void
    {
        Flight::render('pages/login', ['titre' => 'Connexion']);
    }

    public function login(): void
    {
        $email = $_POST['email'] ?? null;
        $password = $_POST['mot_de_passe'] ?? null;

        if (!is_string($email) || !is_string($password)) {
            setFlash('danger', 'Adresse e-mail ou mot de passe incorrect.');
            Flight::redirect('/connexion', 303);
            return;
        }

        $email = strtolower(trim($email));

        if (TentativeModel::compterEchecsRecents($email) >= 5) {
            setFlash('danger', 'Trop de tentatives. Réessayez dans 15 minutes.');
            Flight::redirect('/connexion', 303);
            return;
        }

        $user = UserModel::findByEmail($email);
        if (
            $user !== null
            && (int) $user['actif'] === 1
            && password_verify($password, $user['mot_de_passe'])
        ) {
            TentativeModel::effacerEchecs($email);

            if (!session_regenerate_id(true)) {
                throw new RuntimeException('Impossible de renouveler la session.');
            }

            unset($user['mot_de_passe']);
            $_SESSION['user'] = $user;
            setFlash('success', 'Connexion réussie.');
            Flight::redirect('/', 303);
            return;
        }

        $ip = filter_var($_SERVER['REMOTE_ADDR'] ?? null, FILTER_VALIDATE_IP);
        if ($ip === false) {
            throw new RuntimeException('Adresse IP cliente indisponible.');
        }

        TentativeModel::enregistrerEchec($email, $ip);
        setFlash('danger', 'Adresse e-mail ou mot de passe incorrect.');
        Flight::redirect('/connexion', 303);
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
            session_destroy();
        }

        Flight::redirect('/', 303);
    }
}
