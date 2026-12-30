<?php declare(strict_types=1);


namespace Api\Application\UseCases;

use Api\Application\Contracts\UseCases\TokenUseCaseContract;
use Api\Application\Entities\Auth;
use Api\Application\Entities\Authentication;
use Api\Exceptions\UserPasswordException;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Contracts\UseCases\AuthUserUseCaseInterface;


class AuthUserUseCase implements AuthUserUseCaseInterface
{

    /**
     * @param UserRepositoryInterfaces $userRepository
     * @param TokenUseCaseContract $tokenUseCase
     */
    public function __construct(
        private UserRepositoryInterfaces $userRepository,
        private TokenUseCaseContract $tokenUseCase,
    ) {
        $this->userRepository = $userRepository;
        $this->tokenUseCase = $tokenUseCase;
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
        
        return new Authentication(
            accessToken: $this->tokenUseCase->generateAccessToken($user, $now),
            refreshToken: $this->tokenUseCase->generateRefreshToken($user, $now),
        );
    }

}
