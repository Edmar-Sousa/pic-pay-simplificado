<?php declare(strict_types=1);


namespace Api\Application\Entities;

use function intval;


final class Transfer
{

    public int $balance;

    public function __construct(
        public string $document,
        public string $keyType,
        float $balance,
    )
    {
        $this->document = $document;
        $this->keyType = $keyType;
        $this->balance = intval($balance * 100);
    }


    /**
     * @return int
     */
    public function getBalance(): int
    {
        return $this->balance;
    }

}
