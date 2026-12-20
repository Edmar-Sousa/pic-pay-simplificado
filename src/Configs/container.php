<?php declare(strict_types=1);


use Api\Interfaces\Repositories\AccountRepositoryInterfaces;
use Api\Interfaces\Repositories\DocumentRepositoryInterfaces;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\TransferUseCaseInterface;
use Api\Repositories\AccountRepository;
use Api\Repositories\DocumentRepository;
use Api\Repositories\UserRepository;
use Api\UseCases\TransferUseCase;

use DI\Container;
use DI\ContainerBuilder;


return static function (): Container
{
    $builder = new ContainerBuilder();

    $builder->addDefinitions([
        UserRepositoryInterfaces::class => \DI\autowire(UserRepository::class),
        TransferUseCaseInterface::class => \DI\autowire(TransferUseCase::class),
        UserRepositoryInterfaces::class => \DI\autowire(UserRepository::class),
        AccountRepositoryInterfaces::class => \DI\autowire(AccountRepository::class),
        DocumentRepositoryInterfaces::class => \DI\autowire(DocumentRepository::class),
    ]);
    
    return $builder->build();
};

