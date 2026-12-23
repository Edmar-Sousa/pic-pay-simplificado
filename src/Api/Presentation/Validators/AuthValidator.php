<?php declare(strict_types=1);

namespace Api\Presentation\Validators;

use Respect\Validation\Validator as v;


class AuthValidator
{
    use Validator;


    public string $email;
    public string $password;


    /**
     * @param object{
     *  email: string,
     *  password: string,
     * } $body
     */
    public function __construct(object $body) {
        $this->email = $body->email;
        $this->password = $body->password;
    }


    /**
     * @return array<string, \Respect\Validation\Validatable>
     */
    protected function rules(): array 
    {
        return [
            'email' => v::allOf(
                v::notEmpty(),
                v::email()
            )->setTemplate('Informe um email valido'),

            'password' => v::allOf(
                v::stringType(),
                v::notEmpty(),
                v::length(6, 100)
            )->setTemplate('A senha deve ter no minimo 6 caracteres e no maximo 100'),
        ];
    }
}

