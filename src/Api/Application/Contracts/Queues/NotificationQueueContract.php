<?php declare(strict_types=1);


namespace Api\Application\Contracts\Queues;


interface NotificationQueueContract
{

    public function enqueueNotification(): void;

}
