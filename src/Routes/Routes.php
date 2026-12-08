<?php

use Slim\App;
use App\Controllers\AccueilController;
use App\Controllers\AuthController;
use App\Controllers\EquipesController;

return function (App $app) {
    $app->get('/', [AccueilController::class, 'index']);
    $app->get('/equipes', [EquipesController::class, 'getAllEquipes']);
    $app->get('/equipes/{id}', [EquipesController::class, 'getEquipeById']);

    $app->get('/login', [AuthController::class, 'showLogin']);
    $app->post('/login', [AuthController::class, 'login']);
    $app->post('/logout', [AuthController::class, 'logout']);
};
