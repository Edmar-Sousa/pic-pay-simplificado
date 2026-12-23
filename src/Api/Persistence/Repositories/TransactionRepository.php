<?php declare(strict_types=1);

namespace Api\Persistence\Repositories;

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

}
