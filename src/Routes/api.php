<?php declare(strict_types=1);

use Api\Controllers\AuthController;


global $app;


$app->get('/', [AuthController::class, 'index']);
