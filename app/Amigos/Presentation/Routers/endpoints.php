<?php

use Slim\App;
use App\Amigos\Presentation\Repositories\AmigosRepository;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {
    $app->group('/amigos', function (RouteCollectorProxy $group) {
        $group->get('', [AmigosRepository::class, 'all']);
        $group->get('/{id}', [AmigosRepository::class, 'detail']);
        $group->post('', [AmigosRepository::class, 'create']);
        $group->put('/{id}', [AmigosRepository::class, 'update']);
        $group->delete('/{id}', [AmigosRepository::class, 'delete']);
    });
};
