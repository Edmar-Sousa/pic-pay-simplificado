<?php declare(strict_types=1);


namespace Api\Repositories;


use Api\Entities\Account;
use Api\Interfaces\Repositories\AccountRepositoryInterfaces;
use Api\Models\AccountORM;


final class AccountRepository implements AccountRepositoryInterfaces
{

    /**
     * @param Account $account
     * @return Account
     */
    public function createAccount(Account $account): Account
    {
        $accountStored = AccountORM::create([
            'user_id' => $account->userId,
            'balance' => $account->balance,
        ]);

        return new Account(
            userId: $accountStored->user_id,
            balance: $accountStored->balance,
            id: $accountStored->id,
        );
    }

}
