<?php declare(strict_types=1);

namespace Tests\Unit;

use Tests\Bootstraps\HasApi;
use PHPUnit\Framework\TestCase;
use Slim\Psr7\Factory\ServerRequestFactory;

require_once __DIR__ . '/../../vendor/autoload.php';



final class TransactionTest extends TestCase 
{
    use HasApi;

    
    public function testPjUserTransfer()
    {
        $user = [
            'name' => 'User Teste',
            'email' => 'userteste@picpay.com',
            'password' => '123456',
            'document' => '123.456.789-09',
            'type' => 'PF'
        ];
        
        $request = $this->makeRequest('/user', 'POST', $user);
        $response = $this->app->handle($request);
        $response->getBody()->rewind();


        $user = [
            'name' => 'cnpj user',
            'email' => 'cnpjuser@picpay.com',
            'password' => '123456',
            'document' => '12.113.718/0001-73',
            'type' => 'PJ'
        ];

        $request = $this->makeRequest('/user', 'POST', $user);
        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $auth = [
            'email' => $user['email'],
            'password' => $user['password'],
        ];

        $request = $this->makeRequest('/auth', 'POST', $auth);
        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $tokens = json_decode($response->getBody()->getContents(), true);

        $transfer = [
            'document' => 'userteste@picpay.com',
            'balance' => 2
        ];

        $request = $this->makeRequest('/transfer', 'POST', $transfer, ['Authorization' => 'Bearer ' . $tokens['accessToken']]);
        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $this->assertSame(403, $response->getStatusCode());
    }

}
