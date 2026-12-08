<?php

use App\Services\Database;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/Config/env.php';

$pdo = Database::getConnection();

session_start();

$app = AppFactory::create();
$app->addBodyParsingMiddleware();

$routes = require __DIR__ . '/../src/Routes/Routes.php';
$routes($app);

$app->run();
