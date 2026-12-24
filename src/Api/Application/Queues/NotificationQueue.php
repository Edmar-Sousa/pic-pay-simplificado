<?php declare(strict_types=1);

namespace Api\Application\Queues;

use Api\Application\Contracts\Queues\NotificationQueueContract;
use Shared\RabbitMQ\RabbitMQPublisher;


class NotificationQueue extends RabbitMQPublisher implements NotificationQueueContract
{


    public function __construct() 
    {
        parent::__construct('notification');
    }


    public function enqueueNotification(): void
    {
        $msg = [ 'transaction' => '123' ];
        $this->publish($msg);
    }


}

