<?php declare(strict_types=1);

use DI\Bridge\Slim\Bridge;
use Illuminate\Database\Capsule\Manager as Capsule;
use Api\Presentation\Middlewares\ErrorMiddleware;

$_ENV['JWT_SECREAT'] = 'desafio-pic-pay-123-desafio-pic-pay-123';
$_ENV['JWT_EXPIRES_MINUTES'] = 5;
$_ENV['JWT_REFRESH_HOUR'] = 2;

static $capsule = null;

if ($capsule === null) {
    $capsule = new Capsule();
    $capsule->addConnection([
        'driver'   => 'sqlite',
        'database' => './test.sqlite',
        'prefix'   => '',
        'foreign_key_constraints' => true,
    ]);

    $capsule->setAsGlobal();
    $capsule->bootEloquent();
}

$container = require __DIR__ . '/../../tests/Bootstraps/container.php';
$app = Bridge::create($container());

$routes = require __DIR__ . '/../../src/Api/Presentation/Routes/api.php';
$routes($app);

$app->add(new ErrorMiddleware());

return $app;