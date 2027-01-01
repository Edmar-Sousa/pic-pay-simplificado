<?php declare(strict_types=1);

namespace Api\Application\UseCases;

use Api\Application\Contracts\Repositories\TransactionRepositoryInterfaces;
use Api\Application\Contracts\UseCases\PaginationTransactionsUseCaseContracts;

use Api\Application\Entities\Pagination;
use Api\Application\Entities\Transaction;


class PaginationTransactionsUseCase implements PaginationTransactionsUseCaseContracts
{

    public function __construct(
        private TransactionRepositoryInterfaces $transactionRepository
    ) {
        $this->transactionRepository = $transactionRepository;
    }


    /**
     * @param int $page
     * @param int $perPage
     * @return Pagination<Transaction>
     */
    public function getPaginationTransactions(int $page, int $perPage): Pagination
    {
        $transactions = $this->transactionRepository->paginateTransactions(
            $page, 
            $perPage
        );
        
        return new Pagination($page, $perPage, $transactions);
    }

}
