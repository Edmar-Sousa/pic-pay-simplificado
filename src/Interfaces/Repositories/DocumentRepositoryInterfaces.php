<?php declare(strict_types=1);


namespace Api\Interfaces\Repositories;

use Api\Entities\Document;
use Api\Exceptions\DocumentAlreadyExistsException;


interface DocumentRepositoryInterfaces
{

    /**
     * @param string $value
     * @throws DocumentAlreadyExistsException
     */
    public function checkUserDocumentAlreadyExists(string $value): void;


    /**
     * @param Document $document
     * @return Document
     */
    public function createDocument(Document $document): Document;

}

