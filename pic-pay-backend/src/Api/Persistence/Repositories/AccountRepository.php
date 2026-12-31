<?php declare(strict_types=1);


namespace Api\Persistence\Repositories;


use Api\Application\Entities\Account;
use Api\Application\Entities\Transfer;
use Api\Application\Contracts\Repositories\AccountRepositoryInterfaces;
use Api\Persistence\Models\AccountORM;

use Exception;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Connection;


final class AccountRepository implements AccountRepositoryInterfaces
{

    private Connection $currentConnection;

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


    public function beginTransaction(): void
    {
        $this->currentConnection = Capsule::connection();
        $this->currentConnection->beginTransaction();
    }

    public function commitTransaction(): void
    {
        $this->currentConnection->commit();
    }

    public function rollbackTransaction(): void
    {
        $this->currentConnection->rollBack();
    }


    public function getUserAccountWithLock(string $userId): Account
    {
        $account = AccountORM::where('user_id', $userId)
            ->lockForUpdate()
            ->first();
        
        return new Account(
            id: $account->id,
            balance: $account->balance,
            userId: $account->user_id
        );
    }

    public function completeTransferWithAccounts(Account $from, Account $to, Transfer $transfer): bool
    {
        try 
        {
            $balance = $transfer->getBalance();

            AccountORM::where('id', $from->id)
                ->update([
                    'balance' => $from->balance - $balance,
                ]);

            AccountORM::where('id', $to->id)
                ->update([
                    'balance' => $to->balance + $balance,
                ]);

            return true;
        }
        catch (Exception $err) 
        {
            return false;
        }
    }



    /**
     * @param string $userId
     * @return Account
     */
    public function getUserAccount(string $userId): Account
    {
        $account = AccountORM::where('user_id', $userId)
            ->first();
        
        return new Account(
            id: $account->id,
            balance: $account->balance,
            userId: $account->user_id
        );
    }
}
