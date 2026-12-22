<?php declare(strict_types=1);


namespace Api\Entities;


final class Transfer
{

    public function __construct(
        public string $document,
        public int $balance,
    )
    {
        $this->document = $document;
        $this->balance = $balance;
    }


    public function getBalance()
    {
        return $this->balance * 100;
    }

}
