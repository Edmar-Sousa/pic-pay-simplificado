<?php declare(strict_types=1);

namespace Worker;

use Exception;
use PhpAmqpLib\Message\AMQPMessage;

use Api\Application\Entities\User;
use Api\Application\Entities\Transaction;

use Shared\Contracts\Services\NotifierServiceContract;
use Shared\RabbitMQ\RabbitMQConsumer;


class NotificationWorker extends RabbitMQConsumer
{


    public function __construct(
        private NotifierServiceContract $notifierService,
    ) 
    {
        parent::__construct('notification');
        $this->notifierService = $notifierService;
    }


    public function process(AMQPMessage $msg): void
    {
        /**
         * @var array{
         *   from: array{
         *    id: string,
         *    name: string,
         *    email: string,
         *    type: string
         *  },
         *  to: array{
         *    id: string,
         *    name: string,
         *    email: string,
         *    type: string
         *  },
         *  transaction: array{
         *    fromAccount: string,
         *    toAccount: string,
         *    owner: string,
         *    value: int,
         *    id: string
         *  }
         * } $data
         */
        $data = json_decode($msg->getBody(), true);
        $tries = 0;
        $maxTries = 5;

        while ($tries < $maxTries)
        {
            $result = $this->notifierService->notifier(
                $data['transaction']['id']
            );

            if ($result)
            {
                echo "[info] Notification sended with success" . PHP_EOL;
                return;
            }

            sleep(1);
            $tries += 1;
        }

        throw new Exception('Error to send notification');
    }

}
