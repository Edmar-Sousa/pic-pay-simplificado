<?php declare(strict_types=1);


namespace Api\Application\Contracts\Repositories;

use Api\Application\Entities\User;


interface UserRepositoryInterfaces
{

    /**
     * @param User $user
     * @return User
     */
    public function register(User $user): User;

    /**
     * @param string $email
     * @return User
     */
    public function findUserWithEmail(string $email): User;

    /**
     * @param string $id
     * @return User
     */
    public function findUserWithId(string $id): User;

    /**
     * @param string $value
     * @return User
     */
    public function findUserToReceiveTransfer(string $value): User;
}

