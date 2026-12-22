<?php declare(strict_types=1);


namespace Api\Entities;

use function intval;


final class Transfer
{

    public int $balance;

    public function __construct(
        public string $document,
        float $balance,
    )
    {
        $this->document = $document;
        $this->balance = intval($balance * 100);
    }


    public function getBalance()
    {
        return $this->balance;
    }

}
