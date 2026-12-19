<?php declare(strict_types=1);

namespace Api\UseCases;

use Api\Entities\User;
use Api\Exceptions\JwtExpiredException;
use Api\Exceptions\JwtInvalidException;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\AuthenticatedUserUseCaseInterface;
use Api\Repositories\UserRepository;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use RuntimeException;


class AuthenticatedUserUseCase implements AuthenticatedUserUseCaseInterface
{
    private UserRepositoryInterfaces $userRepository;


    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }


    /**
     * @param string $token
     * @return User
     */
    public function authenticatedUser(string $token): User
    {
        try 
        {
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
            $payload = JWT::decode($token, new Key($_ENV['JWT_SECREAT'], 'HS256'));

            if (time() > $payload->iat)
                throw new JwtExpiredException();

            return $this->userRepository->findUserWithId($payload->user->id);
        }

        catch (RuntimeException $err)
        {
            if ($err instanceof ExpiredException) throw new JwtExpiredException();
            if ($err instanceof SignatureInvalidException) throw new JwtInvalidException();
            throw $err;
        }


    }

}

