<?php declare(strict_types=1);

namespace Api\Exceptions;


class JwtExpiredException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'O token esta expirado', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            401
        );
    }

}
