<?php declare(strict_types=1);

namespace Api\Contracts\UseCases;

use Api\Application\Entities\Auth;
use Api\Application\Entities\Authentication;


interface AuthUserUseCaseInterface
{

    public function auth(Auth $auth): Authentication;

}

