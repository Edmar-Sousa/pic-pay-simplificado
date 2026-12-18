<?php declare(strict_types=1);

use Api\Controllers\AuthController;
use Api\Controllers\UserController;
use Slim\App;


return static function (App $app): void 
{
    $app->post('/user', [UserController::class, 'create']);
    $app->get('/', [AuthController::class, 'index']);
};



