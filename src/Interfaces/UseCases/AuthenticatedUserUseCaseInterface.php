<?php declare(strict_types=1);

namespace Api\Interfaces\UseCases;

use Api\Entities\User;


interface AuthenticatedUserUseCaseInterface
{

    /**
     * @param string $token
     * @return User
     */
    public function authenticatedUser(string $token): User;

}
