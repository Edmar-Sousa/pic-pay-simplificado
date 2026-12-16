<?php declare(strict_types=1);

use Api\Controllers\AuthController;
use Api\Controllers\UserController;


global $app;

$app->post('/user', [UserController::class, 'create']);

$app->get('/', [AuthController::class, 'index']);

