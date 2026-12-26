<?php declare(strict_types=1);

namespace Api\Application\UseCases;

use Api\Application\Constants\KeyType;
use Api\Application\Contracts\Repositories\DocumentRepositoryInterfaces;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Contracts\UseCases\FindUserUseCaseContract;
use Api\Application\Entities\User;


class FindUserUseCase implements FindUserUseCaseContract
{

    public function __construct(
        private UserRepositoryInterfaces $userRepository,
        private DocumentRepositoryInterfaces $documentRepository,
    )
    {
        $this->userRepository = $userRepository;
        $this->documentRepository = $documentRepository;
    }


    /**
     * @param string $keyType
     * @param string $document
     * @return User
     */
    public function findUser(string $keyType, string $document): User
    {

        $key = match ($keyType) {
            KeyType::EMAIL => $document,

            KeyType::CPF, 
            KeyType::CNPJ => preg_replace('/[^\d]/', '', $document),
        };


        $user = $this->userRepository->findUserToReceiveTransfer($key);
        $document = $this->documentRepository->findDocumentOfUser($user->id);
        
        $user->documentValue = hiddenDocumentDigits($document->type, $user->documentValue);
        $document->value = hiddenDocumentDigits($document->type, $document->value);

        $user->addDocument($document);

        return $user;
    }

}
