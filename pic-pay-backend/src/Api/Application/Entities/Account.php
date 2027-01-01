<?php declare(strict_types=1);


namespace Api\Application\Entities;

use Illuminate\Support\Carbon;
use JsonSerializable;


final class Account implements JsonSerializable
{

    public function __construct(
        public string $userId,
        public int $balance,

        public ?string $id = null,
        public ?User $user = null,

        public ?Carbon $createdAt = null,
        public ?Carbon $updatedAt = null,
    ) 
    {
        $this->userId = $userId;
        $this->balance = $balance;
        $this->id = $id;
        $this->user = $user;

        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }
    


    /**
     * @return array{
     *   id: string,
     *   user_id: string,
     *   balance: int,
     *   user?: User,
     *   created_at?: string,
     *   updated_at?: string
     * }
     */
    public function jsonSerialize(): array 
    {
        $account = [
            'id' => $this->id,
            'user_id' => $this->userId,
            'balance' => $this->balance,
        ];

        if (isset($this->createdAt)) $account['created_at'] = $this->createdAt->toIsoString();
        if (isset($this->updatedAt)) $account['updated_at'] = $this->updatedAt->toIsoString();

        if (isset($this->user)) $account['user'] = $this->user;

        return $account;
    }
}

