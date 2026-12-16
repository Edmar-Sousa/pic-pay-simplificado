<?php declare(strict_types=1);

namespace Api\Exceptions;


class ValidationException extends CustomException
{

    /**
     * @param string $message
     * @param array<string, string> $messages
     */
    public function __construct(
        string $message = 'Erro na validação dos dados', 
        array $messages = []
    ) {
        parent::__construct(
            $message,
            $messages,
            400
        );
    }

}
