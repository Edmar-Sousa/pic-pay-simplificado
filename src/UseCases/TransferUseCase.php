<?php declare(strict_types=1);

namespace Api\UseCases;

use Api\Constants\UserType;
use Api\Entities\Account;
use Api\Entities\Transfer;
use Api\Entities\User;
use Api\Exceptions\InsufficientBalanceException;
use Api\Exceptions\UserUnauthorizedTransferException;
use Api\Interfaces\Repositories\AccountRepositoryInterfaces;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\TransferUseCaseInterface;


class TransferUseCase implements TransferUseCaseInterface
{



    public function __construct(
        private UserRepositoryInterfaces $userRepository,
        private AccountRepositoryInterfaces $accountRepository,
    )
    {
        $this->userRepository = $userRepository;
        $this->accountRepository = $accountRepository;
    }


    private function userAllowedTransfer(User & $fromUser): void
    {
        if ($fromUser->type == UserType::PJ)
            throw new UserUnauthorizedTransferException();
    }

    private function checkBalanceBeforeTranfer(Account $fromUserAccount, Transfer $transfer) 
    {
        if ($fromUserAccount->balance - $transfer->balance > 0)
        {
            $this->accountRepository->rollbackTransaction();
            throw new InsufficientBalanceException();
        }
    }

    public function transfer(User $fromUser, Transfer $transfer)
    {
        $this->userAllowedTransfer($fromUser);
        $toUser = $this->userRepository->findUserToReceiveTransfer($transfer->document);
        
        $this->accountRepository->beginTransaction();

        $fromUserAccount = $this->accountRepository->getUserAccountWithLock($fromUser->id);

        $this->checkBalanceBeforeTranfer($fromUserAccount, $transfer);
        // TODO: request to check allowed transfer


        $toUserAccount = $this->accountRepository->getUserAccountWithLock($toUser->id);
        $transaction = $this->accountRepository->completeTransferWithAccounts(
            $fromUserAccount, 
            $toUserAccount, 
            $transfer
        );

        if ($transaction) 
            $this->accountRepository->commitTransaction();
        else 
            $this->accountRepository->rollbackTransaction();
    }

}
