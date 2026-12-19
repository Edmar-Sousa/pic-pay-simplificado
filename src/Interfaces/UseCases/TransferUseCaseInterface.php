<?php declare(strict_types=1);

namespace Api\Interfaces\UseCases;

use Api\Entities\Transfer;
use Api\Entities\User;


interface TransferUseCaseInterface
{

    public function transfer(User $user, Transfer $transfer);

}

