<?php

use Slim\App;
use App\Controllers\AccueilController;
use App\Controllers\AuthController;
use App\Controllers\EquipesController;
use App\Middleware\AuthMiddleware;

return function (App $app) {
    // Routes publiques (pas de middleware)
    $app->get('/', [AccueilController::class, 'index']);
    $app->get('/login', [AuthController::class, 'showLogin']);
    $app->post('/login', [AuthController::class, 'login']);
    $app->post('/logout', [AuthController::class, 'logout']);

    // Routes protégées : il faut être connecté
    $app->group('', function ($group) {
        $group->get('/equipes', [EquipesController::class, 'getAllEquipes']);
        $group->get('/equipes/{id}', [EquipesController::class, 'getEquipeById']);
    })->add(AuthMiddleware::class);
};
