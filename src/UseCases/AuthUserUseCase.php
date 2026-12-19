<?php declare(strict_types=1);


namespace Api\UseCases;

use Api\Entities\Auth;
use Api\Entities\Authentication;
use Api\Exceptions\UserPasswordException;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\AuthUserUseCaseInterface;
use Api\Repositories\UserRepository;
use Firebase\JWT\JWT;

use function intval;

class AuthUserUseCase implements AuthUserUseCaseInterface
{

    private UserRepositoryInterfaces $userRepository;


    public function __construct() {
        $this->userRepository = new UserRepository();
    }


    public function auth(Auth $auth): Authentication
    {
        $user = $this->userRepository->findUserWithEmail($auth->email);
        
        if (!password_verify($auth->password, $user->password))
            throw new UserPasswordException();

        $now = time();
        $payload = [
            'id' => $user->id,
            'name' => $user->name,
            'type' => $user->type,
        ];

        $accessToken = [
            'user' => $payload,

            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + intval($_ENV['JWT_EXPIRES_MINUTES']) * 60,
        ];

        $refreshToken = [
            'user' => $payload,

            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + intval($_ENV['JWT_REFRESH_HOUR']) * 60 * 60,
        ];


        return new Authentication(
            accessToken: JWT::encode($accessToken, $_ENV['JWT_SECREAT'], 'HS256'),
            refreshToken: JWT::encode($refreshToken, $_ENV['JWT_SECREAT'], 'HS256'),
        );
    }

}
