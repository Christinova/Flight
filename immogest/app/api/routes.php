<?php

require_once __DIR__ . '/v1/CommandeControllerV1.php';

require_once __DIR__ . '/Reponse.php';

Flight::group('/api/v1', function (): void {
    Flight::route('GET /commandes', [CommandeControllerV1::class, 'lister'])
        ->addMiddleware([new AuthMiddleware()]);
    Flight::route('GET /commandes/@id:[0-9]+', [CommandeControllerV1::class, 'lire'])
        ->addMiddleware([new AuthMiddleware()]);
});
