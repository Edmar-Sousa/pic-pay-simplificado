<?php declare(strict_types=1);

namespace Api\Interfaces\UseCases;

use Api\Entities\Auth;
use Api\Entities\Authentication;


interface AuthUserUseCaseInterface
{

    public function auth(Auth $auth): Authentication;

}

