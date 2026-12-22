<?php declare(strict_types=1);

namespace Api\Interfaces\UseCases;

use Api\Entities\Transaction;
use Api\Entities\Transfer;
use Api\Entities\User;


interface TransferUseCaseInterface
{

    /**
     * @param User $user
     * @param Transfer $transfer
     * @return Transaction
     */
    public function transfer(User $user, Transfer $transfer): Transaction;

}

