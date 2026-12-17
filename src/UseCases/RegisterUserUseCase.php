<?php declare(strict_types=1);

namespace Api\UseCases;

use Api\Entities\User;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\RegisterUserUseCaseInterface;
use Api\Repositories\UserRepository;


final class RegisterUserUseCase implements RegisterUserUseCaseInterface
{

    private UserRepositoryInterfaces $userRepository;


    public function __construct() {
        $this->userRepository = new UserRepository();
    }


    public function register(User $user): User
    {
        return $this->userRepository->register($user);
    }
}
