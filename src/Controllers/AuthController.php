<?php declare(strict_types=1);

namespace Api\Controllers;

use Api\DTOs\AuthDTO;
use Api\Entities\Auth;
use Api\Interfaces\UseCases\AuthUserUseCaseInterface;
use Api\UseCases\AuthUserUseCase;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;



class AuthController extends Controller
{

    private AuthUserUseCaseInterface $authUserUseCase;


    public function __construct()
    {
        $this->authUserUseCase = new AuthUserUseCase();
    }


    public function index(Request $request, Response $response): Response
    {
        /**
         * @var object{
         *  email: string,
         *  password: string,
         * }
         */
        $body = json_decode($request->getBody()->getContents());

        $validation = new AuthDTO($body);
        $validation->validate();

        $authenticated = $this->authUserUseCase->auth(new Auth(
            email: $validation->email,
            password: $validation->password,
        ));

        return $this->json($response, $authenticated);
    }
}

