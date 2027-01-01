<?php declare(strict_types=1);

namespace Api\Persistence\Repositories;

use Api\Application\Entities\Account;
use Api\Application\Entities\Transaction;
use Api\Application\Entities\User;
use Api\Application\Contracts\Repositories\TransactionRepositoryInterfaces;
use Api\Persistence\Models\TransactionORM;


class TransactionRepository implements TransactionRepositoryInterfaces
{

    public function createTransaction(Transaction $transaction): Transaction
    {
        $transactionStored = TransactionORM::create([
            'from_account' => $transaction->fromAccount,
            'to_account' => $transaction->toAccount,
            'owner' => $transaction->owner,
            'value' => $transaction->value,
        ]);

        return new Transaction(
            id: $transactionStored->id,
            fromAccount: $transactionStored->from_account,
            toAccount: $transactionStored->to_account,
            owner: $transactionStored->owner,
            value: $transactionStored->value,
        );
    }


    /**
     * @param TransactionORM $trans
     * @return Transaction
     */
    private function callbackTransaction(TransactionORM $trans): Transaction
    {

        $formatter = fn ($account) => new Account(
            id: $account->id,
            userId: $account->user_id,
            balance: 0,

            createdAt: $account->created_at,
            updatedAt: $account->updated_at,

            user: new User(
                id: $account->user->id,
                name: $account->user->name,
                email: $account->user->email,
                type: $account->user->type,

                createdAt: $account->user->created_at,
                updatedAt: $account->user->updated_at,
            ),
        );

        $fromUser = $formatter($trans->fromAccount);
        $toUser = $formatter($trans->toAccount);


        return new Transaction(
            id: $trans->id,
            fromAccount: $trans->from_account,
            toAccount: $trans->to_account,
            owner: $trans->owner,
            value: $trans->value,

            createdAt: $trans->created_at,
            updatedAt: $trans->updated_at,

            from: $fromUser,
            to: $toUser,
        );

    }


    /**
     * @param int $page
     * @param int $perPage
     * @return Transaction[]
     */
    public function paginateTransactions(int $page, int $perPage): array
    {
        $transaction = TransactionORM::with([
            'fromAccount' => fn ($query) => $query->with('user'),
            'toAccount' => fn ($query) => $query->with('user'),
        ])
            ->paginate(
                perPage: $perPage,
                page: $page
            );
        
        return array_map(
            [$this, 'callbackTransaction'], 
            $transaction->all()
        );

    }
}
