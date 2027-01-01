<?php declare(strict_types=1);


use Api\Application\Contracts\Queues\NotificationQueueContract;
use Api\Application\Contracts\Repositories\AccountRepositoryInterfaces;
use Api\Application\Contracts\Repositories\DocumentRepositoryInterfaces;
use Api\Application\Contracts\Repositories\TransactionRepositoryInterfaces;
use Api\Application\Contracts\Repositories\UserRepositoryInterfaces;

use Api\Application\Contracts\UseCases\FindUserUseCaseContract;
use Api\Application\Contracts\UseCases\PaginationTransactionsUseCaseContracts;
use Api\Application\Contracts\UseCases\TokenUseCaseContract;
use Api\Application\Contracts\UseCases\UserInformationUseCaseContract;
use Api\Application\UseCases\FindUserUseCase;
use Api\Application\UseCases\PaginationTransactionsUseCase;
use Api\Application\UseCases\TokenUseCase;
use Api\Application\UseCases\UserInformationUseCase;
use Shared\Contracts\Services\AuthorizeServiceContract;
use Shared\Services\AuthorizeService;

use Api\Application\Contracts\UseCases\AuthUserUseCaseInterface;
use Api\Application\Contracts\UseCases\RegisterUserUseCaseInterface;
use Api\Application\Contracts\UseCases\TransferUseCaseInterface;

use Api\Application\Queues\NotificationQueue;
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
        FindUserUseCaseContract::class => \DI\autowire(FindUserUseCase::class),
        TokenUseCaseContract::class => \DI\autowire(TokenUseCase::class),
        UserInformationUseCaseContract::class => \DI\autowire(UserInformationUseCase::class),
        PaginationTransactionsUseCaseContracts::class => \DI\autowire(PaginationTransactionsUseCase::class),

        AuthorizeServiceContract::class => \DI\autowire(AuthorizeService::class),

        NotificationQueueContract::class => \DI\autowire(NotificationQueue::class),
    ]);
    
    return $builder->build();
};

