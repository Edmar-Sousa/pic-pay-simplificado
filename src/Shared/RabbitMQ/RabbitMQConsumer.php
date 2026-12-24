<?php declare(strict_types=1);

namespace Shared\RabbitMQ;

use Exception;
use PhpAmqpLib\Message\AMQPMessage;
use Shared\Contracts\ConsumerContract;





abstract class RabbitMQConsumer extends RabbitMQConnection implements ConsumerContract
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
     * @param AMQPMessage $msg
     * @return void
     */
    abstract protected function process(AMQPMessage $msg): void;

    
    final public function run(): void
    {

        $this->channel->basic_consume(
            queue: $this->queue,
            consumer_tag: '',
            no_local: false,
            no_ack: false,
            exclusive: false,
            nowait: false,
            callback: function (AMQPMessage $msg): void {
                try 
                {
                    $this->process($msg);
                    $msg->ack();
                }
                catch (Exception $err) 
                {
                    $msg->nack();
                }
            }
        );


        while ($this->channel->is_consuming()) {
            $this->channel->wait();
        }

    }
    
}

