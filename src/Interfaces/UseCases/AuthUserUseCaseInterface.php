<?php declare(strict_types=1);

namespace Api\Interfaces;

use Api\Entities\Auth;


interface AuthUserUseCaseInterface
{

    public function auth(Auth $auth);

}

