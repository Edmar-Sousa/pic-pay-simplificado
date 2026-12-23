<?php declare(strict_types=1);


namespace Api\Application\UseCases;

use Api\Application\Entities\Auth;
use Api\Application\Entities\Authentication;
use Api\Exceptions\UserPasswordException;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Contracts\UseCases\AuthUserUseCaseInterface;
use Firebase\JWT\JWT;

use function intval;
use function Api\Application\Utils\readEnv;


class AuthUserUseCase implements AuthUserUseCaseInterface
{

    /**
     * @param UserRepositoryInterfaces $userRepository
     */
    public function __construct(private UserRepositoryInterfaces $userRepository) {
        $this->userRepository = $userRepository;
    }


    /**
     * @param Auth $auth
     * @throws UserPasswordException
     * @return Authentication
     */
    public function auth(Auth $auth): Authentication
    {
        $user = $this->userRepository->findUserWithEmail($auth->email);
        
        if (!password_verify($auth->password, (string) $user->password))
            throw new UserPasswordException();

        $now = time();
        $expiresEnv = intval(readEnv('JWT_EXPIRES_MINUTES'));
        $refreshHourEnv = intval(readEnv('JWT_REFRESH_HOUR'));

        $payload = [
            'id' => $user->id,
            'name' => $user->name,
            'type' => $user->type,
        ];

        $accessToken = [
            'user' => $payload,

            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $expiresEnv * 60,
        ];

        $refreshToken = [
            'user' => $payload,

            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $refreshHourEnv * 60 * 60,
        ];


        return new Authentication(
            accessToken: JWT::encode($accessToken, readEnv('JWT_SECREAT'), 'HS256'),
            refreshToken: JWT::encode($refreshToken, readEnv('JWT_SECREAT'), 'HS256'),
        );
    }

}
