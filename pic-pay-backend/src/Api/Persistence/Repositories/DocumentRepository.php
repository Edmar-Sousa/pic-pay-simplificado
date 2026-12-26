<?php declare(strict_types=1);


namespace Api\Persistence\Repositories;


use Api\Application\Entities\Document;
use Api\Exceptions\DocumentAlreadyExistsException;
use Api\Application\Contracts\Repositories\DocumentRepositoryInterfaces;
use Api\Exceptions\DocumentNotFoundException;
use Api\Persistence\Models\DocumentORM;


final class DocumentRepository implements DocumentRepositoryInterfaces
{

    /**
     * @param string $userId
     * @return Document
     */
    public function findDocumentOfUser(string $userId): Document
    {
        $document = DocumentORM::where('user_id', $userId)
            ->first();

        if (!$document)
            throw new DocumentNotFoundException();

        return new Document(
            id: $document->id,
            userId: $document->user_id,
            type: $document->type,
            value: $document->value,
        );
    }

    /**
     * @param string $value
     * @throws DocumentAlreadyExistsException
     */
    public function checkUserDocumentAlreadyExists(string $value): void
    {
        $existsDocumentRegistred = DocumentORM::where('value', $value)->exists();

        if ($existsDocumentRegistred)
            throw new DocumentAlreadyExistsException();
    }



    /**
     * @param Document $document
     * @return Document
     */
    public function createDocument(Document $document): Document
    {
        $documentStored = DocumentORM::create([
            'user_id' => $document->userId,
            'type' => $document->type,
            'value' => $document->value,
        ]);

        return new Document(
            userId: $documentStored->user_id,
            type: $documentStored->type,
            value: $documentStored->value,
            id: $documentStored->id
        );
    }
}
