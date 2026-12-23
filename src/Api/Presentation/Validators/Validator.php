<?php declare(strict_types=1);

namespace Api\Presentation\Validators;

use Api\Exceptions\ValidationException;
use Respect\Validation\Exceptions\NestedValidationException;


use function count;


trait Validator 
{

    /**
     * @return array<string, \Respect\Validation\Validatable>
     */
    abstract protected function rules(): array;


    /**
     * @return array<string, callable>
     */
    protected function afterRules(): array 
    {
        return [];
    }


    /**
     * @param array<string, string> $errors
     * @return void
     */
    private function validateFields(array & $errors): void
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


    /**
     * @param array<string, string> $errors
     * @return void
     */
    private function validateFieldsAfter(array & $errors): void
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


    /**
     * @throws ValidationException
     * @return void
     */
    final public function validate(): void
    {
        $errors = [];
        
        $this->validateFields($errors);
        $this->validateFieldsAfter($errors);

        if (count($errors) > 0)
            throw new ValidationException(messages: $errors);
    }

}
