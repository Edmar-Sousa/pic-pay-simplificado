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


    protected function afterRules(): array 
    {
        return [];
    }


    private function validateFields(array & $errors)
    {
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
    }


    private function validateFieldsAfter(array & $errors)
    {
        $afterRules = $this->afterRules();

        if (count($afterRules) == 0 || count($errors) != 0) 
            return;

        foreach ($afterRules as $field => $rule)
        {
            try 
            {
                $rule();
            }
            catch (NestedValidationException $err) 
            {
                $errors[$field] = $err->getMessage();
            }
        }
    } 


    final public function validate(): void
    {
        $errors = [];
        
        $this->validateFields($errors);
        $this->validateFieldsAfter($errors);

        if (count($errors) > 0)
            throw new ValidationException(messages: $errors);
    }

}
