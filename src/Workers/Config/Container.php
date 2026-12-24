<?php declare(strict_types=1);


use DI\ContainerBuilder;
use Shared\Contracts\Services\NotifierServiceContract;
use Shared\Services\NotifierService;

use function DI\autowire;


$builder = new ContainerBuilder();

$builder->addDefinitions([
    NotifierServiceContract::class => DI\autowire(NotifierService::class),
]);

$container = $builder->build();
return $container;
