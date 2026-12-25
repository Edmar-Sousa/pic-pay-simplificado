<?php declare(strict_types=1);


require_once __DIR__ . '/../../../vendor/autoload.php';

use DI\Container;
use Worker\NotificationWorker;

/**
 * @var Container
 */
$container = require __DIR__ . '/../Config/Container.php';


/**
 * @var NotificationWorker
 */
$notificationWorker = $container->get(NotificationWorker::class);
$notificationWorker->run();

