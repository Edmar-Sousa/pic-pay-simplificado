<?php declare(strict_types=1);


namespace Api\Interfaces\Repositories;

use Api\Entities\Account;


interface AccountRepositoryInterfaces
{


    /**
     * @param Account $account
     * @return Account
     */
    public function createAccount(Account $account): Account;

}

