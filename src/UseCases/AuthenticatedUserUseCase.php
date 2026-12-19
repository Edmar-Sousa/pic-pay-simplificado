<?php declare(strict_types=1);

namespace Api\UseCases;

use Api\Entities\User;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\AuthenticatedUserUseCaseInterface;
use Api\Repositories\UserRepository;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;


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
         * }
         */
        $payload = JWT::decode($token, new Key($_ENV['JWT_SECREAT'], 'HS256'));

        return $this->userRepository->findUserWithId($payload->user->id);
    }

}

