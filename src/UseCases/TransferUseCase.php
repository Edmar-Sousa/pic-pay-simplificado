<?php declare(strict_types=1);

namespace Api\UseCases;

use Api\Entities\Transfer;
use Api\Entities\User;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\TransferUseCaseInterface;
use Api\Repositories\UserRepository;


class TransferUseCase implements TransferUseCaseInterface
{

    private UserRepositoryInterfaces $userRepository;


    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }


    public function transfer(User $fromUser, Transfer $transfer)
    {
        $toUser = $this->userRepository->findUserToReceiveTransfer($transfer->document);
        
    }

}
