<?php declare(strict_types=1);


namespace Api\Repositories;


use Api\Entities\User;
use Api\Exceptions\UserEmailAlreadyExistsException;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Models\UserORM;


final class UserRepository implements UserRepositoryInterfaces
{

    public function register(User $user)
    {
        $existUserWithEmail = UserORM::where('email', $user->email)->exists();

        if ($existUserWithEmail) 
            throw new UserEmailAlreadyExistsException();

        $user = UserORM::create([
            'name' => $user->name,
            'email' => $user->email,
            'type' => $user->type,
            'password' => password_hash($user->password, PASSWORD_DEFAULT),
        ]);
    }

}
