<?php declare(strict_types=1);

namespace Api\Exceptions;


class UserNotFoundException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'Usuario não encontrado', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            404
        );
    }

}
