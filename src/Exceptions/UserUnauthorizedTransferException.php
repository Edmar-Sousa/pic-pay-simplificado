<?php declare(strict_types=1);

namespace Api\Exceptions;


class UserUnauthorizedTransferException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'Usuario do tipo PJ não podem fazer transferencias', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            403
        );
    }

}
