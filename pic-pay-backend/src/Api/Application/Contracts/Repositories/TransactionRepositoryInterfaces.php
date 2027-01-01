<?php declare(strict_types=1);

namespace Api\Application\Contracts\Repositories;

use Api\Application\Entities\Transaction;
use Api\Application\Entities\User;


interface TransactionRepositoryInterfaces
{
    
    /**
     * @param Transaction $transaction
     * @return Transaction
     */
    public function createTransaction(Transaction $transaction): Transaction;


    /**
     * @param int $page
     * @param int $perPage
     * @return Transaction[]
     */
    public function paginateTransactions(int $page, int $perPage): array;
}
