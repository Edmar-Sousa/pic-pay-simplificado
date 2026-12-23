<?php declare(strict_types=1);

namespace Api\Contracts\UseCases;

use Api\Entities\User;


interface RegisterUserUseCaseInterface
{
    public function register(User $user): User;
}

