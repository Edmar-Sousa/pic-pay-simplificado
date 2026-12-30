<?php declare(strict_types=1);

namespace Utils;

use Api\Application\Entities\Token;
use Api\Exceptions\JwtExpiredException;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use RuntimeException;

use function is_string;

class AuthToken 
{

    /**
     * @param string $jwtToken
     * @throws JwtExpiredException
     * 
     * @return Token
     */
    public static function parseToken(string $jwtToken): Token
    {

        $secret = $_ENV['JWT_SECREAT'] ?? null;

        if (!is_string($secret))
            throw new RuntimeException('JWT secret not defined in env file');

        /** @var \stdClass&object{
         *     user: \stdClass&object{
         *         id: string,
         *         name: string,
         *         type: string
         *     },
         *     iat: int,
         *     nbf: int,
         *     exp: int
         * } $payload
         */
        $payload = JWT::decode($jwtToken, new Key($secret, 'HS256'));

        if (time() > $payload->exp)
            throw new JwtExpiredException();

        return new Token(
            iat: $payload->iat,
            nbf: $payload->nbf,
            exp: $payload->exp,

            user: (object) [
                'id' => $payload->user->id,
                'name' => $payload->user->name,
                'type' => $payload->user->type,
            ],
        );
    }

}

