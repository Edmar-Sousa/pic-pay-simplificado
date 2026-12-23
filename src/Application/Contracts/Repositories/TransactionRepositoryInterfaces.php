<?php declare(strict_types=1);

namespace Api\Application\Contracts\Repositories;

use Api\Application\Entities\Transaction;
use Api\Application\Entities\User;


interface TransactionRepositoryInterfaces
{
    
    public function createTransaction(Transaction $transaction): Transaction;

}
