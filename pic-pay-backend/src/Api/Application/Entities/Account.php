<?php declare(strict_types=1);


namespace Api\Application\Entities;

use JsonSerializable;


final class Account implements JsonSerializable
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
    


    /**
     * @return array{
     *   id: string,
     *   user_id: string,
     *   balance: int
     * }
     */
    public function jsonSerialize(): array 
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'balance' => $this->balance,
        ];
    }
}

