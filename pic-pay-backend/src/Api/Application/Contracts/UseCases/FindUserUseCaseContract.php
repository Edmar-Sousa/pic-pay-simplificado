<?php declare(strict_types=1);


namespace Api\Application\Contracts\UseCases;

use Api\Application\Entities\User;


interface FindUserUseCaseContract
{

    /**
     * @param string $keyType
     * @param string $document
     * @return User
     */
    public function findUser(string $keyType, string $document): User;

}