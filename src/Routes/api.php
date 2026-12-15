<?php declare(strict_types=1);

use Api\Controllers\AuthController;
use Api\Controllers\UserController;


global $app;

$app->get('/users', [UserController::class, 'index']);
$app->get('/', [AuthController::class, 'index']);

