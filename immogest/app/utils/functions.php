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

function langueCourante(): string
{
    $language = $_SESSION['locale'] ?? 'fr';
    return in_array($language, ['fr', 'en'], true) ? $language : 'fr';
}

function t(string $cle, array $variables = []): string
{
    static $dictionnaires = [];
    $language = langueCourante();
    if (!isset($dictionnaires[$language])) {
        $dictionnaires[$language] = require __DIR__ . '/../lang/' . $language . '.php';
    }

    $texte = $dictionnaires[$language][$cle] ?? $cle;
    foreach ($variables as $nom => $valeur) {
        $texte = str_replace('{' . $nom . '}', (string) $valeur, $texte);
    }
    return $texte;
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

// Ne conserve que les filtres connus d'une liste locale pour éviter les redirections externes.
function safeLocalReturn($candidate, string $path): string
{
    if (!is_string($candidate) || strlen($candidate) > 1000) {
        return $path;
    }

    $parts = parse_url($candidate);
    if ($parts === false || ($parts['path'] ?? '') !== $path || isset($parts['scheme']) || isset($parts['host'])) {
        return $path;
    }

    $raw = [];
    parse_str($parts['query'] ?? '', $raw);
    $params = [];

    if ($path === '/biens') {
        if (isset($raw['q']) && is_string($raw['q'])) {
            $q = mb_substr(trim($raw['q']), 0, 100);
            if ($q !== '') {
                $params['q'] = $q;
            }
        }
        if (isset($raw['type']) && (is_string($raw['type']) || is_int($raw['type'])) && ctype_digit((string) $raw['type'])) {
            $params['type'] = max(0, (int) $raw['type']);
        }
        if (isset($raw['statut']) && in_array($raw['statut'], ['', 'disponible', 'reserve', 'vendu'], true) && $raw['statut'] !== '') {
            $params['statut'] = $raw['statut'];
        }
        if (isset($raw['tri']) && in_array($raw['tri'], ['titre', 'type', 'ville', 'surface', 'prix', 'statut', 'date'], true)) {
            $params['tri'] = $raw['tri'];
        }
        if (isset($raw['sens']) && in_array($raw['sens'], ['asc', 'desc'], true)) {
            $params['sens'] = $raw['sens'];
        }
        if (isset($raw['page']) && (is_string($raw['page']) || is_int($raw['page'])) && ctype_digit((string) $raw['page'])) {
            $params['page'] = min(10000, max(1, (int) $raw['page']));
        }
    } elseif ($path === '/produits') {
        if (isset($raw['q']) && is_string($raw['q'])) {
            $q = mb_substr(trim($raw['q']), 0, 100);
            if ($q !== '') {
                $params['q'] = $q;
            }
        }
        if (isset($raw['categorie']) && (is_string($raw['categorie']) || is_int($raw['categorie'])) && ctype_digit((string) $raw['categorie'])) {
            $params['categorie'] = max(0, (int) $raw['categorie']);
        }
    }

    return $path . ($params ? '?' . http_build_query($params) : '');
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

// Jeton CSRF stocké en session et inclus dans chaque formulaire POST.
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
