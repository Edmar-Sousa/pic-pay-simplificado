<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tests\Bootstraps\HasApi;

final class CreateUserTest extends TestCase
{
    use HasApi;

    public function testCreatePfUserSuccessfully(): void
    {
        $user = [
            'name' => 'User Teste',
            'email' => 'userteste1@picpay.com',
            'password' => '123456',
            'document' => '123.456.789-09',
            'type' => 'PF',
        ];

        $response = $this->post('/user', $user);

        $this->assertSame(201, $response->getStatusCode());
    }

    public function testCannotCreateUserWithInvalidCpf(): void
    {
        $user = [
            'name' => 'CPF Error',
            'email' => 'cpferror@picpay.com',
            'password' => '123456',
            'document' => '123.456.789-00',
            'type' => 'PF',
        ];

        $response = $this->post('/user', $user);
        $responseBody = $this->decodeJson($response);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertArrayHasKey('message', $responseBody);
    }

    public function testCreatePjUserSuccessfully(): void
    {
        $user = [
            'name' => 'CNPJ User',
            'email' => 'cnpjuser1@picpay.com',
            'password' => '123456',
            'document' => '12.113.718/0001-73',
            'type' => 'PJ',
        ];

        $response = $this->post('/user', $user);

        $this->assertSame(201, $response->getStatusCode());
    }
}