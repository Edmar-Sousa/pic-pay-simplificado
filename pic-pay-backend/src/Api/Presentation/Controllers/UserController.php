<?php declare(strict_types=1);

namespace Api\Presentation\Controllers;


use Api\Application\Contracts\UseCases\FindUserUseCaseContract;
use Api\Application\Contracts\UseCases\UserInformationUseCaseContract;
use Api\Presentation\Validators\FindUser;
use Api\Presentation\Validators\FindUserValidator;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use Api\Application\Entities\User;
use Api\Presentation\Validators\UserValidator;
use Api\Application\Contracts\UseCases\RegisterUserUseCaseInterface;



class UserController extends Controller
{



    public function __construct(
        private RegisterUserUseCaseInterface $registerUserUseCase,
        private FindUserUseCaseContract $findUserUseCase,
        private UserInformationUseCaseContract $userInformationUseCase,
    )
    {
        $this->registerUserUseCase = $registerUserUseCase;
        $this->findUserUseCase = $findUserUseCase;
        $this->userInformationUseCase = $userInformationUseCase;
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
                documentValue: preg_replace('/[^0-9]/', '', $validation->document),
                type: $validation->type
            )
        );
        
        return $this->json($response, $user, 201, [ 'Location' => $user->id ]);
    }


    public function find(Request $request, Response $response): Response
    {
        /**
         * @var object{
         *  key_type: string,
         *  document: string,
         * }
         */
        $body = json_decode($request->getBody()->getContents());

        $validation = new FindUserValidator($body);
        $validation->validate();

        $user = $this->findUserUseCase->findUser(
            $validation->keyType, 
            $validation->document
        );

        return $this->json($response, $user);
    }


    public function index(Request $request, Response $response): Response
    {
        /**
         * @var User
         */
        $authUser = $request->getAttribute('authUser');
        $user = $this->userInformationUseCase->getUserInformation($authUser->id);

        return $this->json($response, $user);
    }
}

