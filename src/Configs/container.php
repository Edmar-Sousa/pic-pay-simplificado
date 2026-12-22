<?php declare(strict_types=1);


use Api\Interfaces\Repositories\AccountRepositoryInterfaces;
use Api\Interfaces\Repositories\DocumentRepositoryInterfaces;
use Api\Interfaces\Repositories\TransactionRepositoryInterfaces;
use Api\Interfaces\Repositories\UserRepositoryInterfaces;
use Api\Interfaces\UseCases\AuthUserUseCaseInterface;
use Api\Interfaces\UseCases\RegisterUserUseCaseInterface;
use Api\Interfaces\UseCases\TransferUseCaseInterface;
use Api\Repositories\AccountRepository;
use Api\Repositories\DocumentRepository;
use Api\Repositories\TransactionRepository;
use Api\Repositories\UserRepository;
use Api\UseCases\AuthUserUseCase;
use Api\UseCases\RegisterUserUseCase;
use Api\UseCases\TransferUseCase;

use DI\Container;
use DI\ContainerBuilder;


return static function (): Container
{
    $builder = new ContainerBuilder();

    $builder->addDefinitions([
        AccountRepositoryInterfaces::class => \DI\autowire(AccountRepository::class),
        DocumentRepositoryInterfaces::class => \DI\autowire(DocumentRepository::class),
        UserRepositoryInterfaces::class => \DI\autowire(UserRepository::class),
        TransactionRepositoryInterfaces::class => \DI\autowire(TransactionRepository::class),

        AuthUserUseCaseInterface::class => \DI\autowire(AuthUserUseCase::class),
        TransferUseCaseInterface::class => \DI\autowire(TransferUseCase::class),
        RegisterUserUseCaseInterface::class => \DI\autowire(RegisterUserUseCase::class),
    ]);
    
    return $builder->build();
};

