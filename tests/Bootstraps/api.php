<?php declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use Slim\Factory\AppFactory;
use Illuminate\Database\Capsule\Manager as Capsule;

use Api\Middlewares\ErrorMiddleware;


$capsule = new Capsule();
$capsule->addConnection([
    'driver'   => 'sqlite',
    'database' => './test.sqlite',
    'prefix'   => '',
    'foreign_key_constraints' => true,
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

$app = AppFactory::create();

$routes = require __DIR__ . '/../../src/Routes/api.php';
$routes($app);

$app->add(new ErrorMiddleware());
return $app;
