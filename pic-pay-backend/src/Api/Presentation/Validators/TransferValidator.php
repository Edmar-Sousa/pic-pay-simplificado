<?php declare(strict_types=1);

namespace Api\Presentation\Validators;


use Api\Application\Constants\KeyType;
use Respect\Validation\Validator as v;


class TransferValidator
{
    use Validator;


    public string $document;

    public string $keyType;

    public float $balance;


    /**
     * @param object{
     *  key_type: string,
     *  document: string,
     *  balance: float,
     * } $body
     */
    public function __construct(object $body)
    {
        $this->document = $body->document;
        $this->balance = $body->balance;
        $this->keyType = $body->key_type;
    }


    /**
     * @return array<string, \Respect\Validation\Validatable>
     */
    public function rules(): array
    {
        return [
            'keyType' => v::allOf(
                v::notEmpty(),
                v::stringType(),
                v::in([KeyType::EMAIL, KeyType::CPF, KeyType::CNPJ])
            ),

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


    /**
     * @return array<string, callable>
     */
    protected function afterRules(): array
    {
        return [
            'document' => function (): void {
                match ($this->keyType) {
                    KeyType::CNPJ => v::cnpj()
                        ->setTemplate('A chave informada não corresponde a um cnpj válido')
                        ->assert($this->document),

                    KeyType::CPF => v::cpf()
                        ->setTemplate('A chave informada não corresponde a um cpf válido')
                        ->assert($this->document),

                    KeyType::EMAIL => v::email()
                        ->setTemplate('A chave informada não corresponde a um email válido')
                        ->assert($this->document),

                    default => null,
                };
            }
        ];
    }
}
