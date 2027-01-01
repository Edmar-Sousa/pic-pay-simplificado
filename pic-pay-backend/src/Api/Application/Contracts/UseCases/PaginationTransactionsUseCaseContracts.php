<?php declare(strict_types=1);


namespace Api\Application\Contracts\UseCases;

use Api\Application\Entities\Pagination;
use Api\Application\Entities\Transaction;


interface PaginationTransactionsUseCaseContracts
{

    /**
     * @param int $page
     * @param int $perPage
     * @return Pagination<Transaction>
     */
    public function getPaginationTransactions(int $page, int $perPage): Pagination;
    
}
