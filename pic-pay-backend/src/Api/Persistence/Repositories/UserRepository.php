<?php declare(strict_types=1);


namespace Api\Persistence\Repositories;


use Api\Application\Entities\Account;
use Api\Application\Entities\Document;
use Api\Application\Entities\User;
use Api\Exceptions\CreateUserException;
use Api\Exceptions\UserEmailAlreadyExistsException;
use Api\Exceptions\UserNotFoundException;
use Api\Application\Contracts\Repositories\AccountRepositoryInterfaces;
use Api\Application\Contracts\Repositories\DocumentRepositoryInterfaces;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Constants\UserType;
use Api\Application\Constants\DocumentType;
use Api\Persistence\Models\UserORM;

use Illuminate\Database\Capsule\Manager as Capsule;
use Exception;
use RuntimeException;

final class UserRepository implements UserRepositoryInterfaces
{


    public function __construct(
        private AccountRepositoryInterfaces $accountRepository,
        private DocumentRepositoryInterfaces $documentRepository,
    )
    {
        $this->documentRepository = $documentRepository;
        $this->accountRepository = $accountRepository;
    }


    /**
     * @param string $email
     * @throws UserEmailAlreadyExistsException
     * @return void
     */
    private function checkUserEmailAlreadyExists(string $email): void
    {
        $existUserWithEmail = UserORM::where('email', $email)->exists();

        if ($existUserWithEmail) 
            throw new UserEmailAlreadyExistsException();
    }


    /**
     * @param User $user
     * @return User
     */
    public function createUser(User & $user): User
    {
        $userStored = UserORM::create([
            'name' => $user->name,
            'email' => $user->email,
            'type' => $user->type,
            'password' => password_hash((string) $user->password, PASSWORD_DEFAULT),
        ]);

        return new User(
            id: $userStored->id,
            name: $userStored->name,
            email: $userStored->email,
            type: $userStored->type,
            createdAt: $userStored->created_at,
            updatedAt: $userStored->updated_at,
            documentValue: $user->documentValue,
        );
    }

    /**
     * @param User $user
     * @return User
     */
    public function register(User $user): User
    {
        $this->checkUserEmailAlreadyExists($user->email);
        $this->documentRepository->checkUserDocumentAlreadyExists((string) $user->documentValue);

        $connection = Capsule::connection();
        $connection->beginTransaction();

        try 
        {
            $userCreated = $this->createUser($user);

            $document = $this->documentRepository->createDocument(new Document(
                userId: (string) $userCreated->id,
                value: (string) $user->documentValue,
                type: $user->type == UserType::PJ ? DocumentType::PJ : DocumentType::PF,
            ));

            $account = $this->accountRepository->createAccount(new Account(
                userId: (string) $userCreated->id,
                balance: 10 * 100,
            ));

            $userCreated->addDocument($document);
            $userCreated->addAccount($account);

            $connection->commit();
            return $userCreated;
        }

        catch (Exception $err) 
        {
            $connection->rollBack();
            throw new CreateUserException();
        }

    }


    /**
     * @param string $email
     * @throws UserNotFoundException
     * @return User
     */
    public function findUserWithEmail(string $email): User
    {
        $user = UserORM::with('document')
            ->where('email', $email)
            ->first();

        if ($user == null)
            throw new UserNotFoundException();

        if ($user->document == null)
            throw new RuntimeException('Erro user not have a document');

        return new User(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            type: $user->type,
            password: $user->password,
            createdAt: $user->created_at,
            updatedAt: $user->updated_at,
            documentValue: $user->document->value
        );
    }


    /**
     * @param string $id
     * @return User
     */
    public function findUserWithId(string $id): User
    {
        $user = UserORM::with('document')
            ->where('id', $id)
            ->first();

        if ($user == null)
            throw new UserNotFoundException();

        if ($user->document == null)
            throw new RuntimeException('Erro user not have a document');

        return new User(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            type: $user->type,
            createdAt: $user->created_at,
            updatedAt: $user->updated_at,
            documentValue: $user->document->value
        );
    }


    /**
     * @param string $value
     * @return User
     */
    public function findUserToReceiveTransfer(string $value): User
    {
        $user = UserORM::select([
            'users.id AS id',
            'users.email AS email',
            'users.name AS name',
            'users.type AS type',
            'users.created_at AS created_at',
            'users.updated_at AS updated_at',
            'documents.value AS document',
        ])
        ->join('documents', 'users.id', '=', 'documents.user_id')
        ->where(
            fn ($query) => $query->where('users.email', $value)->orWhere('documents.value', $value)
        )
        ->first();

        if (!$user)
            throw new UserNotFoundException();

        return new User(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            type: $user->type,
            createdAt: $user->created_at,
            updatedAt: $user->updated_at,
            documentValue: $user->document
        );
    }
}
