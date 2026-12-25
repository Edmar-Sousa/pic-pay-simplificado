<?php declare(strict_types=1);


namespace Api\Application\Entities;


final class Account
{

    public function __construct(
        public string $userId,
        public int $balance,

        public string|null $id = null,
    ) 
    {
        $this->userId = $userId;
        $this->balance = $balance;
        $this->id = $id;
    }
    
}

