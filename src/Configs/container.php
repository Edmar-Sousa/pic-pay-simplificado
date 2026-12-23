<?php declare(strict_types=1);


use Api\Contracts\Repositories\AccountRepositoryInterfaces;
use Api\Contracts\Repositories\DocumentRepositoryInterfaces;
use Api\Contracts\Repositories\TransactionRepositoryInterfaces;
use Api\Contracts\Repositories\UserRepositoryInterfaces;

use Api\Contracts\UseCases\AuthUserUseCaseInterface;
use Api\Contracts\UseCases\RegisterUserUseCaseInterface;
use Api\Contracts\UseCases\TransferUseCaseInterface;

use Api\Persistence\Repositories\AccountRepository;
use Api\Persistence\Repositories\DocumentRepository;
use Api\Persistence\Repositories\TransactionRepository;
use Api\Persistence\Repositories\UserRepository;

use Api\Application\UseCases\AuthUserUseCase;
use Api\Application\UseCases\RegisterUserUseCase;
use Api\Application\UseCases\TransferUseCase;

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

