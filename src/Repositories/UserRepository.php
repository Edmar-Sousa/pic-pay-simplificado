<?php declare(strict_types=1);


namespace Api\Repositories;


use Api\Entities\User;
use Api\Exceptions\DocumentAlreadyExistsException;
use Api\Exceptions\UserEmailAlreadyExistsException;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Models\DocumentORM;
use Api\Models\UserORM;

use Illuminate\Database\Capsule\Manager as Capsule;
use Exception;

final class UserRepository implements UserRepositoryInterfaces
{

    /**
     * @param User $user
     * @throws UserEmailAlreadyExistsException
     * @return void
     */
    private function checkUserEmailAlreadyExists(User & $user): void
    {
        $existUserWithEmail = UserORM::where('email', $user->email)->exists();

        if ($existUserWithEmail) 
            throw new UserEmailAlreadyExistsException();
    }


    /**
     * @param User $user
     * @throws DocumentAlreadyExistsException
     */
    private function checkUserDocumentAlreadyExists(User & $user)
    {
        $existsDocumentRegistred = DocumentORM::where('value', $user->document)->exists();

        if ($existsDocumentRegistred)
            throw new DocumentAlreadyExistsException();
    }


    /**
     * @param User $user
     * @return TModel
     */
    public function createUser(User & $user)
    {
        return UserORM::create([
            'name' => $user->name,
            'email' => $user->email,
            'type' => $user->type,
            'password' => password_hash($user->password, PASSWORD_DEFAULT),
        ]);
    }

    /**
     * @param User $user
     * @return void
     */
    public function register(User $user)
    {
        $this->checkUserEmailAlreadyExists($user);
        $this->checkUserDocumentAlreadyExists($user);

        $connection = Capsule::connection();
        $connection->beginTransaction();

        try 
        {
            $userId = $this->createUser($user);

            $documentId = DocumentORM::create([
                'user_id' => $userId->id,
                'type' => $user->type == 'PJ' ? 'CNPJ' : 'CPF',
                'value' => $user->document,
            ]);

            $connection->commit();
        }

        catch (Exception $err) 
        {
            $connection->rollBack();

        }

    }

}
