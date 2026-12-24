<?php declare(strict_types=1);


namespace Shared\Contracts;



interface PublisherContract
{
    /**
     * @param array<string, string|int> $data
     * @return void
     */
    public function publish(array $data): void;
}

