<?php declare(strict_types=1);

namespace Api\Exceptions;


class UnauthorizedException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'Informe um token para se autenticar', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            401
        );
    }

}
