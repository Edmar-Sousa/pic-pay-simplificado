<?php declare(strict_types=1);


namespace Api\Application\UseCases;

use Api\Application\Contracts\Repositories\AccountRepositoryInterfaces;
use Api\Application\Contracts\Repositories\DocumentRepositoryInterfaces;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Contracts\UseCases\UserInformationUseCaseContract;
use Api\Application\Entities\Token;
use Api\Application\Entities\User;


class UserInformationUseCase implements UserInformationUseCaseContract
{

    /**
     * @param UserRepositoryInterfaces $userRepository
     * @param AccountRepositoryInterfaces $accountRepository
     * @param DocumentRepositoryInterfaces $documentRepository
     */
    public function __construct(
        private UserRepositoryInterfaces $userRepository,
        private AccountRepositoryInterfaces $accountRepository,
        private DocumentRepositoryInterfaces $documentRepository,
    ) {
        $this->userRepository = $userRepository;
        $this->accountRepository = $accountRepository;
        $this->documentRepository = $documentRepository;
    }


    /**
     * @param string $userId
     * @return User
     */
    public function getUserInformation(string $userId): User
    {
        $user = $this->userRepository->findUserWithId($userId);
        $account = $this->accountRepository->getUserAccount($userId);
        $document = $this->documentRepository->findDocumentOfUser($userId);

        $user->addAccount($account);
        $user->addDocument($document);

        return $user;
    }

}
