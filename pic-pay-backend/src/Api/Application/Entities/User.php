<?php declare(strict_types=1);


namespace Api\Application\Entities;

use Illuminate\Support\Carbon;
use JsonSerializable;


final class User implements JsonSerializable
{

    public Document $document;
    public Account $account;


    public function __construct(
        public string $name,
        public string $email,
        public string $type,
        
        public ?string $documentValue = null,
        public ?string $password = null,
        public ?string $id = null,

        public ?Carbon $createdAt = null,
        public ?Carbon $updatedAt = null,
    ) 
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->documentValue = $documentValue;
        $this->type = $type;
        $this->id = $id;

        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }



    /**
     * @param Document $document
     * @return void
     */
    public function addDocument(Document $document)
    {
        $this->document = $document;
    }


    /**
     * @param Account $account
     * @return void
     */
    public function addAccount(Account $account)
    {
        $this->account = $account;
    }


    /**
     * @return array{
     *  email: string,
     *  id: string|null,
     *  name: string,
     *  type: string,
     *  account?: Account,
     *  document?: Document
     * }
     */
    public function jsonSerialize(): array 
    {
        $user = [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'type' => $this->type,
            'created_at' => $this->createdAt->toIsoString(),
            'updated_at' => $this->updatedAt->toIsoString(),
        ];

        if (isset($this->document)) $user['document'] = $this->document;
        if (isset($this->account)) $user['account'] = $this->account;

        return $user;
    }
}

