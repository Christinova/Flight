<?php

require_once __DIR__ . '/../models/UserModel.php';

class AuthMiddleware
{
    public function __construct(private bool $required = true)
    {
    }

    public function before(): void
    {
        self::verifierSession();

        if ($this->required && !isset($_SESSION['user'])) {
            setFlash('warning', 'Veuillez vous connecter pour accéder à cette page.');
            Flight::redirect('/connexion', 303);
            exit;
        }
    }

    public static function verifierSession(): void
    {
        if (!isset($_SESSION['user'])) {
            return;
        }

        $userId = is_array($_SESSION['user'])
            ? filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT)
            : false;

        if ($userId === false) {
            self::deconnecter('Votre session est invalide. Veuillez vous reconnecter.');
        }

        $user = UserModel::findById($userId);
        if ($user === null || (int) $user['actif'] !== 1) {
            self::deconnecter('Votre compte n’est plus disponible. Veuillez vous reconnecter.');
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'nom' => $user['nom'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }

    public static function verifierConnexion(): void
    {
        if (!isset($_SESSION['user'])) {
            setFlash('warning', 'Veuillez vous connecter pour accéder à cette page.');
            Flight::redirect('/connexion', 303);
            exit;
        }
    }

    private static function deconnecter(string $message): void
    {
        $_SESSION = [];
        if (!session_regenerate_id(true)) {
            throw new RuntimeException('Impossible de renouveler la session.');
        }

        setFlash('warning', $message);
        Flight::redirect('/connexion', 303);
        exit;
    }
}
