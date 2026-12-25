<?php declare(strict_types=1);


namespace Shared\Contracts;

use PhpAmqpLib\Message\AMQPMessage;



interface ConsumerContract
{

    public function run(): void;

}

