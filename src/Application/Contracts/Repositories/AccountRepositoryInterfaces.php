<?php declare(strict_types=1);


namespace Api\Application\Contracts\Repositories;

use Api\Application\Entities\Account;
use Api\Application\Entities\Transfer;


interface AccountRepositoryInterfaces
{


    /**
     * @param Account $account
     * @return Account
     */
    public function createAccount(Account $account): Account;

    public function beginTransaction(): void;
    public function commitTransaction(): void;
    public function rollbackTransaction(): void;

    public function getUserAccountWithLock(string $userId): Account;

    public function completeTransferWithAccounts(Account $from, Account $to, Transfer $transfer): bool;
}

