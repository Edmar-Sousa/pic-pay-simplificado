<?php declare(strict_types=1);

namespace Tests\Unit;

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use Slim\Psr7\Factory\ServerRequestFactory;
use Tests\Bootstraps\HasApi;


final class CreateUserTest extends TestCase
{
    use HasApi;
    

    public function testConfig()
    {
        $request = (new ServerRequestFactory())
            ->createServerRequest('GET', '/')
            ->withHeader('Content-Type', 'application/json');

        $response = $this->app->handle($request);
        
        $this->assertSame(200, $response->getStatusCode());
    }
}

