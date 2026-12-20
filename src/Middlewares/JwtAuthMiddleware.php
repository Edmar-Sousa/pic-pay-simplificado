<?php declare(strict_types=1);

namespace Api\Middlewares;

use Api\Exceptions\JwtExpiredException;
use Api\Exceptions\JwtInvalidException;
use Api\Exceptions\UnauthorizedException;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Repositories\UserRepository;

use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use Psr\Http\Message\ResponseInterface as ResponseInterface;
use Psr\Http\Message\ServerRequestInterface as RequestInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

use RuntimeException;

use function count;


class JwtAuthMiddleware
{

    private UserRepositoryInterfaces $userRepository;


    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }


    private function getAuthorizationToken(RequestInterface & $request): string
    {
        $authHeader = $request->getHeader('Authorization');

        if (count($authHeader) == 0)
            throw new UnauthorizedException();

        return $authHeader[0];
    }

    public function getJwtToken(string $token): string
    {
        $jwtToken = explode(' ', $token);

        if (count($jwtToken) < 2)
            throw new UnauthorizedException();

        return $jwtToken[1];
    }


    public function __invoke(RequestInterface $request, RequestHandler $handler): ResponseInterface
    {

        $authorization = $this->getAuthorizationToken($request);
        $jwtToken = $this->getJwtToken($authorization);

        try {
            /**
             * @var object{
             *  user: {
             *    id: string,
             *    name: string,
             *    type: string,
             *  },
             *  iat: int,
             *  nbf: int,
             *  exp: int,
             * } $payload
             */
            $payload = JWT::decode($jwtToken, new Key($_ENV['JWT_SECREAT'], 'HS256'));

            if (time() > $payload->exp)
                throw new JwtExpiredException();


            $authUser = $this->userRepository->findUserWithId($payload->user->id);
            $request = $request->withAttribute('authUser', $authUser);

            return $handler->handle($request);
        }

        catch (RuntimeException $err)
        {
            if ($err instanceof ExpiredException) throw new JwtExpiredException();
            if ($err instanceof SignatureInvalidException) throw new JwtInvalidException();
            throw $err;
        }

    }
    
}
