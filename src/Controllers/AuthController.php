<?php declare(strict_types=1);

namespace Api\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;



class AuthController 
{
    public function index(Request $request, Response $response): Response
    {
        $response->getBody()->write('Hello World!');
        return $response;
    }
}

