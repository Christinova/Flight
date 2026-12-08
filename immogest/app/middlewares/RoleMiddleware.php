<?php

require_once __DIR__ . '/AuthMiddleware.php';

class RoleMiddleware
{
    public function __construct(private string $roleRequis)
    {
    }

    public function before(): void
    {
        AuthMiddleware::verifierConnexion();

        if (($_SESSION['user']['role'] ?? '') !== $this->roleRequis) {
            $html = Flight::view()->fetch('pages/403', ['titre' => 'Accès refusé']);
            Flight::halt(403, $html);
        }
    }
}
