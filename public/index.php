<?php declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';


use Api\Middlewares\ErrorMiddleware;
use Slim\Factory\AppFactory;


$app = AppFactory::create();

include __DIR__ . '/../src/Configs/eloquent.php';
$routes = require __DIR__ . '/../src/Routes/api.php';
$routes($app);

$app->add(new ErrorMiddleware());
$app->run();
