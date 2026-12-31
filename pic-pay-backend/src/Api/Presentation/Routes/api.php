<?php declare(strict_types=1);

use Api\Presentation\Controllers\AuthController;
use Api\Presentation\Controllers\TransactionController;
use Api\Presentation\Controllers\UserController;
use Api\Presentation\Middlewares\JwtAuthMiddleware;

use Slim\App;


return static function (App $app): void 
{

    
    $app->post('/user', [UserController::class, 'create']);
    $app->get('/user', [UserController::class, 'index'])
        ->add(JwtAuthMiddleware::class);

    $app->post('/auth', [AuthController::class, 'index']);
    $app->post('/auth/refresh', [AuthController::class, 'refresh']);

    $app->post('/recipients/resolve', [UserController::class, 'find'])
        ->add(JwtAuthMiddleware::class);


    $app->post('/transfer', [TransactionController::class, 'index'])
        ->add(JwtAuthMiddleware::class);

    $app->get('/transfer', [TransactionController::class, 'list'])
        ->add(JwtAuthMiddleware::class);



    $app->options('/{routes:.+}', function ($request, $response) {
        return $response;
    });

    $app->add(function ($request, $handler) {
        $response = $handler->handle($request);

        $origin = $request->getHeaderLine('Origin');
        $allowedOrigins = [
            'http://localhost:5173',
            'http://127.0.0.1:5173',
        ];

        if (in_array($origin, $allowedOrigins, true)) {
            $response = $response
                ->withHeader('Access-Control-Allow-Origin', $origin)
                ->withHeader('Access-Control-Allow-Credentials', 'true')
                ->withHeader('Vary', 'Origin');
        }

        return $response
            ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization')
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
    });
};



