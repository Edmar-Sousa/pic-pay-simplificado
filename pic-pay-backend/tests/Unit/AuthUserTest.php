<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tests\Bootstraps\HasApi;

final class AuthUserTest extends TestCase
{
    use HasApi;

    public function testUserCanAuthenticateSuccessfully(): void
    {
        $user = [
            'name' => 'User Teste',
            'email' => 'userteste@picpay.com',
            'password' => '123456',
            'document' => '123.456.789-09',
            'type' => 'PF',
        ];

        $this->post('/user', $user);

        $response = $this->post('/auth', [
            'email' => $user['email'],
            'password' => $user['password'],
        ]);
        $responseBody = $this->decodeJson($response);


        $this->assertSame(200, $response->getStatusCode());
        $this->assertArrayHasKey('accessToken', $responseBody);
        $this->assertArrayHasKey('refreshToken', $responseBody);
    }

    public function testAuthFailsWhenUserNotFound(): void
    {
        $response = $this->post('/auth', [
            'email' => 'notfound2@gmail.com',
            'password' => '123456',
        ]);

        $this->assertSame(404, $response->getStatusCode());
    }
}