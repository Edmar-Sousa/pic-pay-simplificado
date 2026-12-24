<?php declare(strict_types=1);

namespace Worker;

use PhpAmqpLib\Message\AMQPMessage;
use Shared\RabbitMQ\RabbitMQConsumer;


class NotificationWorker extends RabbitMQConsumer
{

    public function __construct() 
    {
        parent::__construct('notification');
    }


    public function process(AMQPMessage $msg): void
    {
        $data = json_decode($msg->getBody(), true);
        print_r($data);
    }

}
