<?php declare(strict_types=1);


namespace Api\Application\Contracts\Queues;

use Api\Application\Entities\User;
use Api\Application\Entities\Transaction;


interface NotificationQueueContract
{

    /**
     * @param array{
     *   from: User,
     *   to: User,
     *   transaction: Transaction
     * } $data
     * @return void
     */
    public function enqueueNotification(array $data): void;

}
