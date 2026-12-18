<?php declare(strict_types=1);

namespace Tests\Bootstraps;

use Slim\App;


trait HasApi
{
    
    private App $app;

    final protected function setUp(): void
    {
        $createdApp = require __DIR__ . '/api.php';
        $this->app = $createdApp;
    }

}

