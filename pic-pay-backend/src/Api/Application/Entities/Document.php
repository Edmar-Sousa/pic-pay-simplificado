<?php declare(strict_types=1);


namespace Api\Application\Entities;


final class Document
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

}

