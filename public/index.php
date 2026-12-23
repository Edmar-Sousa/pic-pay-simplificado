<?php declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';


use Api\Presentation\Middlewares\ErrorMiddleware;
use DI\Bridge\Slim\Bridge;

$container = require __DIR__ . '/../src/Configs/container.php';
$app = Bridge::create($container());


include __DIR__ . '/../src/Configs/eloquent.php';

$app->add(ErrorMiddleware::class);

$routes = require __DIR__ . '/../src/Presentation/Routes/api.php';
$routes($app);

$app->run();
