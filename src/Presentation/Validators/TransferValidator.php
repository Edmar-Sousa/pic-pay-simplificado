<?php declare(strict_types=1);

namespace Api\Presentation\Validators;


use Respect\Validation\Validator as v;


class TransferValidator
{
    use Validator;


    public string $document;

    public float $balance;

    /**
     * @param object{
     *  document: string,
     *  balance: float,
     * } $body
     */
    public function __construct(object $body)
    {
        $this->document = $body->document;
        $this->balance = $body->balance;
    }


    /**
     * @return array<string, \Respect\Validation\Validatable>
     */
    public function rules(): array
    {
        return [
            'document' => v::allOf(
                v::notEmpty(),
                v::stringType(),
                v::anyOf(
                    v::cpf(),
                    v::cnpj(),
                    v::email(),
                )
            )->setTemplate('Informe um CPF, CNPJ ou email valido'),

            'balance' => v::allOf(
                v::notEmpty(),
                v::floatVal(),
                v::min(0.1),
            )->setTemplate('Informe o valor da transferencia'),
        ];
    }
}
