<?php declare(strict_types=1);


namespace Api\Entities;


final class User
{

    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $document,
        public string $type,

        public string|null $id = null,
    ) 
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->document = $document;
        $this->type = $type;
        $this->id = $id;
    }

}

