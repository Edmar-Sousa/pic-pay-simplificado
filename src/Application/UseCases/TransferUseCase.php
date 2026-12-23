<?php declare(strict_types=1);

namespace Api\Application\UseCases;

use Api\Application\Constants\UserType;
use Api\Application\Entities\Account;
use Api\Application\Entities\Transaction;
use Api\Application\Entities\Transfer;
use Api\Application\Entities\User;
use Api\Exceptions\ErrorCompleteTransferingException;
use Api\Exceptions\InsufficientBalanceException;
use Api\Exceptions\UserUnauthorizedTransferException;
use Api\Application\Contracts\Repositories\AccountRepositoryInterfaces;
use Api\Application\Contracts\Repositories\TransactionRepositoryInterfaces;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;
use Api\Application\Contracts\UseCases\TransferUseCaseInterface;


class TransferUseCase implements TransferUseCaseInterface
{


    /**
     * @param UserRepositoryInterfaces $userRepository
     * @param AccountRepositoryInterfaces $accountRepository
     * @param TransactionRepositoryInterfaces $transactionRepository
     */
    public function __construct(
        private UserRepositoryInterfaces $userRepository,
        private AccountRepositoryInterfaces $accountRepository,
        private TransactionRepositoryInterfaces $transactionRepository,
    )
    {
        $this->userRepository = $userRepository;
        $this->accountRepository = $accountRepository;
        $this->transactionRepository = $transactionRepository;
    }


    /**
     * @param User $fromUser
     * @throws UserUnauthorizedTransferException
     * @return void
     */
    private function userAllowedTransfer(User & $fromUser): void
    {
        if ($fromUser->type == UserType::PJ)
            throw new UserUnauthorizedTransferException();
    }


    /**
     * @param Account $fromUserAccount
     * @param Transfer $transfer
     * @throws InsufficientBalanceException
     * @return void
     */
    private function checkBalanceBeforeTranfer(Account $fromUserAccount, Transfer $transfer) 
    {
        if ($fromUserAccount->balance - $transfer->getBalance() < 0)
        {
            $this->accountRepository->rollbackTransaction();
            throw new InsufficientBalanceException();
        }
    }


    /**
     * @param User $fromUser
     * @param Transfer $transfer
     * @throws ErrorCompleteTransferingException
     * @return Transaction
     */
    public function transfer(User $fromUser, Transfer $transfer): Transaction
    {
        $this->userAllowedTransfer($fromUser);
        $toUser = $this->userRepository->findUserToReceiveTransfer($transfer->document);
        
        $this->accountRepository->beginTransaction();
        $fromUserAccount = $this->accountRepository->getUserAccountWithLock($fromUser->id);

        $this->checkBalanceBeforeTranfer($fromUserAccount, $transfer);
        // TODO: request to check allowed transfer


        $toUserAccount = $this->accountRepository->getUserAccountWithLock($toUser->id);
        $isTransferingWithSuccess = $this->accountRepository->completeTransferWithAccounts(
            $fromUserAccount,
            $toUserAccount,
            $transfer
        );

        if (!$isTransferingWithSuccess) 
        {
            $this->accountRepository->rollbackTransaction();
            throw new ErrorCompleteTransferingException();
        }
        
        $transaction = $this->transactionRepository->createTransaction(new Transaction(
            fromAccount: $fromUserAccount->id,
            toAccount: $toUserAccount->id,
            owner: $fromUser->id,
            value: $transfer->getBalance(),
        ));

        $this->accountRepository->commitTransaction();
        return $transaction;
    }

}
