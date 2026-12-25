<?php declare(strict_types=1);

namespace Shared\RabbitMQ;


use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPSocketConnection;


use function Utils\readEnv;


class RabbitMQConnection
{

    protected AMQPSocketConnection $connection;
    protected AMQPChannel $channel;



    public function __construct() {
        $this->connection = new AMQPSocketConnection(
            readEnv('RABBITMQ_HOST'),
            (int) readEnv('RABBITMQ_PORT'),
            readEnv('RABBITMQ_USER'),
            readEnv('RABBITMQ_PASS')
        );

        $this->channel = $this->connection->channel();
    }


    final public function close(): void
    {
        if ($this->channel->is_open())
            $this->channel->close();

        if ($this->connection->isConnected())
            $this->connection->close();
    }


    public function __destruct()
    {
        $this->close();
    }
}

