<?php declare(strict_types=1);

namespace Api\Application\Queues;

use Api\Application\Contracts\Queues\NotificationQueueContract;
use Api\Application\Entities\User;
use Api\Application\Entities\Transaction;

use Shared\RabbitMQ\RabbitMQPublisher;


class NotificationQueue extends RabbitMQPublisher implements NotificationQueueContract
{


    public function __construct() 
    {
        parent::__construct('notification');
    }


    /**
     * @param array{
     *   from: User,
     *   to: User,
     *   transaction: Transaction
     * } $data
     * @return void
     */
    public function enqueueNotification(array $data): void
    {
        $this->publish($data);
    }


}

