<?php declare(strict_types=1);

namespace Tests\Unit;

use Tests\Bootstraps\HasApi;
use PHPUnit\Framework\TestCase;
use Slim\Psr7\Factory\ServerRequestFactory;

require_once __DIR__ . '/../../vendor/autoload.php';



final class AuthUserTest extends TestCase 
{
    use HasApi;



    public function testAuthUser()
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

        $auth = [
            'email' => $user['email'],
            'password' => $user['password'],
        ];
        $request = $this->makeRequest('/auth', 'POST', $auth);


        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertArrayHasKey('accessToken', $responseBody);
        $this->assertArrayHasKey('refreshToken', $responseBody);
    }


     public function testAuthNotFoundUser()
    {

        $user = [
            'name' => 'Not Found',
            'email' => 'notfound@picpay.com',
            'password' => '123456',
            'document' => '123.456.789-09',
            'type' => 'PF'
        ];

        $request = $this->makeRequest('/user', 'POST', $user);
        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $auth = [
            'email' => 'notfound2@gmail.com',
            'password' => $user['password'],
        ];
        $request = $this->makeRequest('/auth', 'POST', $auth);

        $response = $this->app->handle($request);
        $response->getBody()->rewind();

        $this->assertSame(404, $response->getStatusCode());
    }

}
