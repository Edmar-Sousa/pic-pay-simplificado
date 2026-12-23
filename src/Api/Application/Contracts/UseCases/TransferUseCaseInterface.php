<?php declare(strict_types=1);

namespace Api\Application\Contracts\UseCases;

use Api\Application\Entities\Transaction;
use Api\Application\Entities\Transfer;
use Api\Application\Entities\User;


interface TransferUseCaseInterface
{

    /**
     * @param User $user
     * @param Transfer $transfer
     * @return Transaction
     */
    public function transfer(User $user, Transfer $transfer): Transaction;

}

