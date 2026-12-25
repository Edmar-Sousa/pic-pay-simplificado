<?php declare(strict_types=1);

namespace Api\Exceptions;


class InsufficientBalanceException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'Saldo insuficiente para completar a transferencia', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            403
        );
    }

}
