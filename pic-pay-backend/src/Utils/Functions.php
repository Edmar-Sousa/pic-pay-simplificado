<?php declare(strict_types=1);
      use Api\Application\Constants\KeyType;


function hiddenDocumentDigits(string $key, string $document) 
{

    $key = strtolower($key);

    return match ($key) {
        KeyType::CPF => preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '***.$2.$3-**', $document),
        KeyType::CNPJ => preg_replace('/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/', '**.***.$3/$4-**', $document)
    };

}
