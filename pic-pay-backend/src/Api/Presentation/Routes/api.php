<?php declare(strict_types=1);

use Api\Presentation\Controllers\AuthController;
use Api\Presentation\Controllers\TransactionController;
use Api\Presentation\Controllers\UserController;
use Api\Presentation\Middlewares\JwtAuthMiddleware;

use Slim\App;


return static function (App $app): void 
{
    $app->post('/user', [UserController::class, 'create']);

    $app->post('/recipients/resolve', [UserController::class, 'find'])
        ->add(JwtAuthMiddleware::class);

    $app->post('/auth', [AuthController::class, 'index']);


    $app->post('/transfer', [TransactionController::class, 'index'])
        ->add(JwtAuthMiddleware::class);

    $app->get('/', [AuthController::class, 'index']);
};



