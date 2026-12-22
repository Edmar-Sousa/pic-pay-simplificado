<?php declare(strict_types=1);

namespace Api\Repositories;

use Api\Entities\Transaction;
use Api\Entities\User;
use Api\Interfaces\Repositories\TransactionRepositoryInterfaces;
use Api\Models\TransactionORM;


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
