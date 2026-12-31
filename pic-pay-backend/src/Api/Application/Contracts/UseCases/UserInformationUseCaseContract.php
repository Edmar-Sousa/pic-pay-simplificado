<?php declare(strict_types=1);

namespace Api\Application\Contracts\UseCases;

use Api\Application\Entities\Token;
use Api\Application\Entities\User;



interface UserInformationUseCaseContract
{

    /**
     * @param string $userId
     * @return User
     */
    public function getUserInformation(string $userId): User;

}

