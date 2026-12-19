<?php declare(strict_types=1);

namespace Tests\Unit;

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use Slim\Psr7\Factory\ServerRequestFactory;
use Tests\Bootstraps\HasApi;


final class CreateUserTest extends TestCase
{
    use HasApi;
    

    public function testCreateUserCpf()
    {
        $user = [
            'name' => 'User Teste',
            'email' => 'userteste@picpay.com',
            'password' => '123456',
            'document' => '123.456.789-09',
            'type' => 'PF'
        ];

        $request = (new ServerRequestFactory())
            ->createServerRequest('POST', '/user')
            ->withHeader('Content-Type', 'application/json');

        $request->getBody()->write(json_encode($user));
        $request->getBody()->rewind();

        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $this->assertSame(201, $response->getStatusCode());
    }


    public function testCpfInvalid() 
    {
        $user = [
            'name' => 'cpf error',
            'email' => 'cpferror@picpay.com',
            'password' => '123456',
            'document' => '123.456.789-00',
            'type' => 'PF'
        ];

        $request = (new ServerRequestFactory())
            ->createServerRequest('POST', '/user')
            ->withHeader('Content-Type', 'application/json');

        $request->getBody()->write(json_encode($user));
        $request->getBody()->rewind();

        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertArrayHasKey('message', $responseBody);
    }


    public function testcreateUserCnpj() 
    {
        $user = [
            'name' => 'cnpj user',
            'email' => 'cnpjuser@picpay.com',
            'password' => '123456',
            'document' => '12.113.718/0001-73',
            'type' => 'PJ'
        ];

        $request = (new ServerRequestFactory())
            ->createServerRequest('POST', '/user')
            ->withHeader('Content-Type', 'application/json');

        $request->getBody()->write(json_encode($user));
        $request->getBody()->rewind();

        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $this->assertSame(201, $response->getStatusCode());
    }
}

