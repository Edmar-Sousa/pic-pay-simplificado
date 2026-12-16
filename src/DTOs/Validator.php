<?php declare(strict_types=1);

namespace Api\DTOs;

use Api\Exceptions\ValidationException;
use Respect\Validation\Exceptions\NestedValidationException;


use function count;


trait Validator 
{

    /**
     * @return array<string, \Respect\Validation\Validatable>
     */
    abstract protected function rules(): array;



    final public function validate(): void
    {
        $errors = [];
        $data = get_object_vars($this);
        $rules = $this->rules();

        foreach ($rules as $field => $rule) 
        {
            try 
            {
                $rule->assert($data[$field]);
            }
            catch (NestedValidationException $err) 
            {
                $errors[$field] = $err->getMessage();
            }
        }

        if (count($errors) > 0)
            throw new ValidationException(messages: $errors);
    }

}
