<?php declare(strict_types=1);


namespace Api\DTOs;


use Api\Interfaces\UserType;
use Respect\Validation\Validator as v;



class UserDTO
{
    use Validator;


    public string $name;
    public string $email; 
    public string $password; 
    public string $document;
    public string $type;


    /**
     * @param object{
     *  email: string,
     *  name: string,
     *  password: string,
     *  document: string,
     *  type: string
     * } $body
     */
    public function __construct(object $body) {
        $this->email = $body->email ?? '';
        $this->name = $body->name ?? '';
        $this->password = $body->password ?? '';
        $this->document = $body->document ?? '';
        $this->type = $body->type ?? '';
    }


    /**
     * @return array<string, \Respect\Validation\Validatable>
     */
    protected function rules(): array 
    {
        return [
            'name' => v::allOf(
                v::stringType(),
                v::notEmpty(),
                v::length(3, 150)
            )->setTemplate('Nome deve ser valido, com no minimo 3 caracteres'),

            'email' => v::allOf(
                v::notEmpty(),
                v::email()
            )->setTemplate('Informe um email valido'),

            'password' => v::allOf(
                v::stringType(),
                v::notEmpty(),
                v::length(6, 100)
            )->setTemplate('A senha deve ter no minimo 6 caracteres e no maximo 100'),

            'type' => v::allOf(
                v::stringType(),
                v::notEmpty(),
                v::in([UserType::PJ, UserType::PF])
            )->setTemplate('O tipo da conta deve ser PJ ou PF'),

            'document' => v::allOf(
                v::notEmpty(),
                v::stringType(),
                v::callback(fn ($document, $input) =>
                    match ($input['type']) {
                        UserType::PJ => v::cnpj()->validate($document),
                        UserType::PF => v::cpf()->validate($document),
                        default => false
                    }
                ),
            )->setTemplate('Informe um CPF ou CNPJ valido'),
        ];
    }


}

