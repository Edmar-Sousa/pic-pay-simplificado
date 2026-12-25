<?php declare(strict_types=1);

namespace Shared\RabbitMQ;



use PhpAmqpLib\Message\AMQPMessage;
use Shared\Contracts\PublisherContract;


class RabbitMQPublisher extends RabbitMQConnection implements PublisherContract
{



    public function __construct(protected string $queue) 
    {
        parent::__construct();
        $this->queue = $queue;

        $this->channel->queue_declare(
            queue: $this->queue,
            passive: false,
            durable: true,
            exclusive: false,
            auto_delete: false,
            nowait: false
        );
    }

    /**
     * @param array<string, string|int> $data
     * @return void
     */
    public function publish(array $data): void
    {
        $message = new AMQPMessage(json_encode($data, JSON_THROW_ON_ERROR));

        $this->channel->basic_publish(
            msg: $message, 
            exchange: '',
            routing_key: $this->queue,
        );
    }
}

