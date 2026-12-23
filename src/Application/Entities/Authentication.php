<?php declare(strict_types=1);


namespace Api\Application\Entities;


final class Authentication
{

    public function __construct(
        public string $accessToken,
        public string $refreshToken,
    )
    {
        $this->accessToken = $accessToken;
        $this->refreshToken = $refreshToken;
    }
    
}
