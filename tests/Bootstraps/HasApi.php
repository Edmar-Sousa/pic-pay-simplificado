<?php declare(strict_types=1);

namespace Tests\Bootstraps;

use Api\Models\AccountORM;
use Api\Models\DocumentORM;
use Api\Models\UserORM;
use Psr\Http\Message\ServerRequestInterface;
use Slim\App;
use Slim\Psr7\Factory\ServerRequestFactory;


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


    final protected function makeRequest(string $uri, string $method = 'GET', ?array $body = null, ?array $headers = null): ServerRequestInterface
    {
        $request = (new ServerRequestFactory())
            ->createServerRequest($method, $uri)
            ->withHeader('Content-Type', 'application/json');

        if ($headers != null) 
        {
            foreach ($headers as $header => $value)
                $request = $request->withHeader($header, $value);
        }

        if ($body != null) {
            $request->getBody()->write(json_encode($body));
            $request->getBody()->rewind();
        }

        return $request;
    }

}

