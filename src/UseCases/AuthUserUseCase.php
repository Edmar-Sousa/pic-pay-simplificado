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
