<?php declare(strict_types=1);


namespace Api\Application\Entities;

use JsonSerializable;


final class Document implements JsonSerializable
{

    public function __construct(
        public string $userId,
        public string $type,
        public string $value,

        public string|null $id = null,
    ) 
    {
        $this->userId = $userId;
        $this->value = $value;
        $this->type = $type;
        $this->id = $id;
    }



    /**
     * @return array{
     *   id: string,
     *   user_id: string,
     *   value: string,
     *   type: string
     * }
     */
    public function jsonSerialize(): array 
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'value' => hiddenDocumentDigits($this->type, $this->value),
            'type' => $this->type,
        ];
    }
}

