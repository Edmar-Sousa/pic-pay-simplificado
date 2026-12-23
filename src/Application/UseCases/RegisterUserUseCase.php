<?php declare(strict_types=1);

namespace Api\Application\UseCases;

use Api\Application\Entities\User;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Contracts\UseCases\RegisterUserUseCaseInterface;


final class RegisterUserUseCase implements RegisterUserUseCaseInterface
{



    public function __construct(private UserRepositoryInterfaces $userRepository) {
        $this->userRepository = $userRepository;
    }


    public function register(User $user): User
    {
        return $this->userRepository->register($user);
    }
}
