<?php
// Échappe le texte pour éviter les failles XSS
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Rôle de l'utilisateur connecté (null si visiteur)
function currentRole(): ?string
{
    return $_SESSION['user']['role'] ?? null;
}

// Message affiché une seule fois à la prochaine page ('succes' ou 'erreur')
function flash(string $type, string $message): void
{
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

function pullFlashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}

// Affiche une vue dans le layout commun
function render(string $vue, array $data = [], int $status = 200): void
{
    Flight::response()->status($status);
    extract($data);
    $titre = $titre ?? 'ImmoGest';
    require __DIR__ . '/../views/include/header.php';
    require __DIR__ . '/../views/include/flash.php';
    require __DIR__ . "/../views/pages/$vue.php";
    require __DIR__ . '/../views/include/footer.php';
}

// Jeton CSRF : un secret en session, recopié dans chaque formulaire POST
function csrfToken(): string
{
    return $_SESSION['_csrf_token'] ??= bin2hex(random_bytes(32));
}

function csrfField(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrfToken()) . '">';
}

function csrfValide(): bool
{
    $envoye = $_POST['_csrf_token'] ?? null;
    return is_string($envoye)
        && isset($_SESSION['_csrf_token'])
        && hash_equals($_SESSION['_csrf_token'], $envoye);
}
