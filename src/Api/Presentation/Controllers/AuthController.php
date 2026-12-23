<?php declare(strict_types=1);

namespace Api\Presentation\Controllers;

use Api\Presentation\Validators\AuthValidator;
use Api\Application\Entities\Auth;
use Api\Application\Contracts\UseCases\AuthUserUseCaseInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;



class AuthController extends Controller
{



    public function __construct(private AuthUserUseCaseInterface $authUserUseCase)
    {
        $this->authUserUseCase = $authUserUseCase;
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

        $validation = new AuthValidator($body);
        $validation->validate();

        $authenticated = $this->authUserUseCase->auth(new Auth(
            email: $validation->email,
            password: $validation->password,
        ));

        return $this->json($response, $authenticated);
    }
}

