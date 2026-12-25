<?php declare(strict_types=1);

namespace Api\Exceptions;


class UserEmailAlreadyExistsException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'O email informado já foi cadastrado', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            400
        );
    }

}
