<?php declare(strict_types=1);

namespace Tests\Bootstraps;

use Illuminate\Database\Capsule\Manager as Capsule;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\App;
use Slim\Psr7\Factory\ServerRequestFactory;

trait HasApi
{
    private App $app;

    
    protected function useTransaction(): bool
    {
        return true;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->app = require __DIR__ . '/api.php';

        if ($this->useTransaction()) {
            Capsule::connection()->beginTransaction();
        }
    }

    protected function tearDown(): void
    {
        if ($this->useTransaction()) {
            Capsule::connection()->rollBack();
        }

        parent::tearDown();
    }

    protected function post(string $uri, array $body = [], array $headers = []): ResponseInterface
    {
        $request = $this->makeRequest($uri, 'POST', $body, $headers);
        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        return $response;
    }

    protected function decodeJson(ResponseInterface $response): array
    {
        $response->getBody()->rewind();
        return json_decode($response->getBody()->getContents(), true) ?? [];
    }

    protected function authenticate(string $email, string $password): string
    {
        $response = $this->post('/auth', [
            'email' => $email,
            'password' => $password,
        ]);

        $tokens = $this->decodeJson($response);
        return $tokens['accessToken'];
    }

    protected function makeRequest(
        string $uri,
        string $method = 'GET',
        ?array $body = null,
        array $headers = []
    ): ServerRequestInterface {
        $request = (new ServerRequestFactory())
            ->createServerRequest($method, $uri)
            ->withHeader('Content-Type', 'application/json');

        foreach ($headers as $header => $value) {
            $request = $request->withHeader($header, $value);
        }

        if ($body !== null) {
            $request->getBody()->write(json_encode($body));
            $request->getBody()->rewind();
        }

        return $request;
    }
}