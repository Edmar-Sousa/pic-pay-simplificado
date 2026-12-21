<?php declare(strict_types=1);

namespace Api\UseCases;

use Api\Entities\Transfer;
use Api\Entities\User;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\TransferUseCaseInterface;


class TransferUseCase implements TransferUseCaseInterface
{



    public function __construct(private UserRepositoryInterfaces $userRepository)
    {
        $this->userRepository = $userRepository;
    }


    public function transfer(User $fromUser, Transfer $transfer)
    {

        $toUser = $this->userRepository->findUserToReceiveTransfer($transfer->document);
        
    }

}
