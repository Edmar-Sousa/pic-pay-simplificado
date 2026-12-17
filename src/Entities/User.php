<?php declare(strict_types=1);


namespace Api\Entities;


final class User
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
    ) 
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->documentValue = $documentValue;
        $this->type = $type;
        $this->id = $id;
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
}

