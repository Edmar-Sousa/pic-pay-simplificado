<?php declare(strict_types=1);

namespace Api\Application\Entities;

use Illuminate\Support\Carbon;
use JsonSerializable;


class Transaction implements JsonSerializable
{

    public function __construct(
        public string $fromAccount,
        public string $toAccount,
        public string $owner,
        public int $value,

        public ?string $id = null,
        
        public ?Account $from = null,
        public ?Account $to = null,

        public ?Carbon $createdAt = null,
        public ?Carbon $updatedAt = null,
    )
    {
        $this->fromAccount = $fromAccount;
        $this->toAccount = $toAccount;
        $this->owner = $owner;
        $this->value = $value;

        $this->id = $id;
        $this->from = $from;
        $this->to = $to;

        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }


    /**
     * @return array{
     *   fromAccount: string,
     *   toAccount: string,
     *   owner: string,
     *   value: int,
     *   from?: Account,
     *   to?: Account
     * }
     */
    public function jsonSerialize(): array
    {

        $transaction = [
            'fromAccount' => $this->fromAccount,
            'toAccount' => $this->toAccount,
            'owner' => $this->owner,
            'value' => $this->value,

            'created_at' => $this->createdAt->toIsoString(),
            'updated_at' => $this->updatedAt->toIsoString(),
        ];

        if (isset($this->from)) $transaction['from'] = $this->from;
        if (isset($this->to)) $transaction['to'] = $this->to;

        return $transaction;
    }
}
