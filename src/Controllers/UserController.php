<?php declare(strict_types=1);

namespace Api\Controllers;

use Api\DTOs\UserDTO;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use Api\Models\User;



class UserController 
{
    
    public function create(Request $request, Response $response): Response
    {
        /**
         * @var object{
         *  email: string,
         *  name: string,
         *  password: string,
         *  document: string,
         *  type: string
         * }
         */
        $body = json_decode($request->getBody()->getContents());
        
        $validation = new UserDTO($body);
        $validation->validate();

        return $response;
    }

}

