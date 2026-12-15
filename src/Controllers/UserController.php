<?php declare(strict_types=1);

namespace Api\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use Api\Models\User;



class UserController 
{
    
    public function index(Request $request, Response $response) 
    {
        $response = $response->withHeader('Content-Type', 'application/json');
        $response->getBody()->write(json_encode(User::all()));
        
        return $response;
    }

}

