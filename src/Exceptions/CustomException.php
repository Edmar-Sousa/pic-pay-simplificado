<?php declare(strict_types=1);


namespace Api\Exceptions;

use Exception;



class CustomException extends Exception
{


    /**
     * @param string $message
     * @param array<string, string> $messages
     * @param int $code
     */
    public function __construct(
        string $message, 
        protected array $messages = [], 
        int $code = 500
    ) 
    {
        parent::__construct($message, $code);
        $this->messages = $messages;
    }


    /**
     * @return array<string, string> $messages
     */
    final public function getMessages(): array
    {
        return $this->messages;
    }

}
