<?php declare(strict_types=1);

namespace Api\Presentation\Controllers;

use Api\Application\Contracts\UseCases\TokenUseCaseContract;
use Api\Exceptions\UnauthorizedException;
use Api\Presentation\Validators\AuthValidator;
use Api\Application\Entities\Auth;
use Api\Application\Contracts\UseCases\AuthUserUseCaseInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use Utils\AuthToken;

use function Utils\readEnv;
use function sprintf;
use function intval;
use function boolval;


class AuthController extends Controller
{



    public function __construct(
        private AuthUserUseCaseInterface $authUserUseCase,
        private TokenUseCaseContract $tokenUseCase,
    )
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

        $expires = gmdate('D, d M Y H:i:s T', time() + (intval(readEnv('JWT_REFRESH_HOUR')) * 60 * 60));

        $cookie = sprintf(
            'refresh_token=%s; Expires=%s; Path=/auth; HttpOnly; SameSite=Lax', 
            urlencode($authenticated->refreshToken),
            $expires,
            boolval(readEnv('APP_PRODUCTION')) ? '; Secure' : ''
        );

        return $this->json($response, $authenticated, headers: ['Set-Cookie' => $cookie]);
    }


    public function refresh(Request $request, Response $response): Response
    {
        $cookies = $request->getCookieParams();
        $refreshToken = $cookies['refresh_token'] ?? null;

        if (!$refreshToken)
            return throw new UnauthorizedException('Refresh token ausente');

        $decoded = AuthToken::parseToken($refreshToken);
        $newAccessToken = $this->tokenUseCase->refreshAccessToken($decoded->user->id);

        return $this->json(
            $response,
            $newAccessToken,
        );
    }
}

