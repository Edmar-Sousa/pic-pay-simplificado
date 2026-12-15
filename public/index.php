<?php declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';


use Slim\Factory\AppFactory;


$app = AppFactory::create();

include __DIR__ . '/../src/Configs/eloquent.php';
include __DIR__ . '/../src/Routes/api.php';

$app->run();
