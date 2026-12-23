<?php declare(strict_types=1);

namespace Api\Exceptions;


class DocumentAlreadyExistsException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'O documento informado já esta em uso', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            400
        );
    }

}
