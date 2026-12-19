<?php declare(strict_types=1);


namespace Api\Interfaces\Repositories;

use Api\Entities\User;


interface UserRepositoryInterfaces
{

    public function register(User $user): User;

    public function findUserWithEmail(string $email): User;

    public function findUserWithId(string $id): User;

    public function findUserToReceiveTransfer(string $value): User;
}

