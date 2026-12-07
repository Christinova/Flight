<?php
// Affiche une page d'erreur dans le layout, avec le bon code HTTP, puis arrête la requête
function abort(int $status, string $vue, array $data = []): void
{
    ob_start();
    render($vue, $data, $status);
    $html = ob_get_clean();
    Flight::halt($status, $html);
}
