<?php declare(strict_types=1);


namespace Api\Application\Contracts\Repositories;

use Api\Application\Entities\User;


interface UserRepositoryInterfaces
{

    /**
     * @param User $user
     * @return void
     */
    public function register(User $user): User;

    /**
     * @param string $email
     * @return void
     */
    public function findUserWithEmail(string $email): User;

    /**
     * @param string $id
     * @return void
     */
    public function findUserWithId(string $id): User;

    /**
     * @param string $value
     * @return void
     */
    public function findUserToReceiveTransfer(string $value): User;
}

