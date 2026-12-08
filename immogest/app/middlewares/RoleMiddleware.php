<?php
// Garde : il faut avoir un rôle précis (à placer APRÈS AuthMiddleware)
class RoleMiddleware
{
    private string $role;

    public function __construct(string $role)
    {
        $this->role = $role;
    }

    public function before(array $params): void
    {
        if (currentRole() !== $this->role) {
            abort(403, '403', ['titre' => 'Accès refusé']);
        }
    }
}
