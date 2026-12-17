<?php declare(strict_types=1);

namespace Api\Controllers;


use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use Api\Entities\User;
use Api\DTOs\UserDTO;
use Api\Interfaces\UseCases\RegisterUserUseCaseInterface;
use Api\UseCases\RegisterUserUseCase;



class UserController extends Controller
{

    private RegisterUserUseCaseInterface $registerUserUseCase;


    public function __construct()
    {
        $this->registerUserUseCase = new RegisterUserUseCase();
    }

    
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

        $user = $this->registerUserUseCase->register(
            new User(
                name: $validation->name,
                email: $validation->email,
                password: $validation->password,
                documentValue: $validation->document,
                type: $validation->type
            )
        );
        
        return $this->json($response, $user, 201, [ 'Location' => $user->id ]);
    }

}

