<?php declare(strict_types=1);


namespace Api\Application\UseCases;

use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Contracts\UseCases\TokenUseCaseContract;

use Api\Application\Entities\Authentication;
use Api\Application\Entities\User;
use Firebase\JWT\JWT;

use function intval;
use function Utils\readEnv;



class TokenUseCase implements TokenUseCaseContract
{


    /**
     * @param UserRepositoryInterfaces $userRepository
     */
    public function __construct(private UserRepositoryInterfaces $userRepository) {
        $this->userRepository = $userRepository;
    }


    /**
     * @param User $user
     * @param int $now
     * @return string
     */
    public function generateAccessToken(User $user, int $now): string
    {
        $expiresEnv = intval(readEnv('JWT_EXPIRES_MINUTES'));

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

        return JWT::encode($accessToken, readEnv('JWT_SECREAT'), 'HS256');
    }


    /**
     * @param User $user
     * @param int $now
     * 
     * @return string
     */
    public function generateRefreshToken(User $user, int $now): string
    {
        $refreshHourEnv = intval(readEnv('JWT_REFRESH_HOUR'));

        $payload = [
            'id' => $user->id,
            'name' => $user->name,
            'type' => $user->type,
        ];

        $refreshToken = [
            'user' => $payload,

            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $refreshHourEnv * 60 * 60,
        ];

        return JWT::encode($refreshToken, readEnv('JWT_SECREAT'), 'HS256');
    }


    /**
     * @param string $userId
     * @return Authentication
     */
    public function refreshAccessToken(string $userId): Authentication
    {
        $user = $this->userRepository->findUserWithId($userId);
        $now = time();

        return new Authentication(
            accessToken: $this->generateAccessToken($user, $now)
        );

    }

}
