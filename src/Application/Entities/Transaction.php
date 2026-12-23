<?php declare(strict_types=1);

namespace Api\Application\Entities;


class Transaction
{

    public function __construct(
        public string $fromAccount,
        public string $toAccount,
        public string $owner,
        public int $value,
        public ?string $id = null,
    )
    {
        $this->fromAccount = $fromAccount;
        $this->toAccount = $toAccount;
        $this->owner = $owner;
        $this->value = $value;
        $this->id = $id;
    }

}
