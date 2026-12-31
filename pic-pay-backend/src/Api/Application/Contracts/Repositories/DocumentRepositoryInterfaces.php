<?php declare(strict_types=1);


namespace Api\Application\Contracts\Repositories;

use Api\Application\Entities\Document;
use Api\Exceptions\DocumentAlreadyExistsException;


interface DocumentRepositoryInterfaces
{

    /**
     * @param string $userId
     * @return Document
     */
    public function findDocumentOfUser(string $userId): Document;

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

