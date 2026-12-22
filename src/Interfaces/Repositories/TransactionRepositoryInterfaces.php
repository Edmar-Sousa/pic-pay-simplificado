<?php declare(strict_types=1);

namespace Api\Interfaces\Repositories;

use Api\Entities\Transaction;
use Api\Entities\User;


interface TransactionRepositoryInterfaces
{
    
    public function createTransaction(Transaction $transaction): Transaction;

}
