<?php declare(strict_types=1);

namespace Api\Exceptions;


class CreateUserException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'Erro ao criar usuario, tente novamente mais tarde', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            400
        );
    }

}
