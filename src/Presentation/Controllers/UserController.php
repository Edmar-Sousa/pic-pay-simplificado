<?php declare(strict_types=1);

namespace Api\Presentation\Controllers;


use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use Api\Application\Entities\User;
use Api\Presentation\Validators\UserValidator;
use Api\Application\Contracts\UseCases\RegisterUserUseCaseInterface;



class UserController extends Controller
{



    public function __construct(private RegisterUserUseCaseInterface $registerUserUseCase)
    {
        $this->registerUserUseCase = $registerUserUseCase;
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
        
        $validation = new UserValidator($body);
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

