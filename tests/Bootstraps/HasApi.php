<?php declare(strict_types=1);

namespace Tests\Bootstraps;

use Api\Models\AccountORM;
use Api\Models\DocumentORM;
use Api\Models\UserORM;
use Slim\App;


trait HasApi
{
    
    private App $app;

    final protected function setUp(): void
    {
        $createdApp = require __DIR__ . '/api.php';
        $this->app = $createdApp;

        AccountORM::query()->delete();
        DocumentORM::query()->delete();
        UserORM::query()->delete();
    }

}

