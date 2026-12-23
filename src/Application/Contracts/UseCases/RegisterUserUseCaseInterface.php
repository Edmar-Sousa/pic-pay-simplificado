<?php declare(strict_types=1);

namespace Api\Application\Contracts\UseCases;

use Api\Application\Entities\User;


interface RegisterUserUseCaseInterface
{
    public function register(User $user): User;
}

