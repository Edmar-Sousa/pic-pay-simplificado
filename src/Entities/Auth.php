<?php declare(strict_types=1);


namespace Api\Entities;


final class Auth
{

    public function __construct(
        public string $email,
        public string $password,
    )
    {
        $this->email = $email;
        $this->password = $password;
    }
    
}
