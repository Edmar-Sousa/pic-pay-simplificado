<?php declare(strict_types=1);


namespace Api\Application\UseCases;

use Api\Application\Entities\Auth;
use Api\Application\Entities\Authentication;
use Api\Exceptions\UserPasswordException;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Contracts\UseCases\AuthUserUseCaseInterface;
use Firebase\JWT\JWT;


class AuthUserUseCase implements AuthUserUseCaseInterface
{

    /**
     * @param UserRepositoryInterfaces $userRepository
     */
    public function __construct(private UserRepositoryInterfaces $userRepository) {
        $this->userRepository = $userRepository;
    }


    // TODO: change to one function
    /**
     * @return int
     */
    private function getExpiresMinutesFromEnv(): int
    {
        $expiresEnv = $_ENV['JWT_EXPIRES_MINUTES'] ?? null;
        return is_numeric($expiresEnv) ? (int) $expiresEnv : 5;
    }

    /**
     * @return int
     */
    private function getHourMinutesFromEnv(): int
    {
        $refreshHourEnv = $_ENV['JWT_REFRESH_HOUR'] ?? null;
        return is_numeric($refreshHourEnv) ? (int) $refreshHourEnv : 2;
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
        $expiresEnv = $this->getExpiresMinutesFromEnv();
        $refreshHourEnv = $this->getHourMinutesFromEnv();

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
            // @phpstan-ignore-next-line
            accessToken: JWT::encode($accessToken, $_ENV['JWT_SECREAT'], 'HS256'),
            // @phpstan-ignore-next-line
            refreshToken: JWT::encode($refreshToken, $_ENV['JWT_SECREAT'], 'HS256'),
        );
    }

}
