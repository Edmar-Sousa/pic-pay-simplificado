<?php declare(strict_types=1);

namespace Tests\Unit;

use Api\Persistence\Models\AccountORM;
use Api\Persistence\Models\UserORM;
use PHPUnit\Framework\TestCase;
use Tests\Bootstraps\HasApi;

use function intval;

final class TransactionTest extends TestCase
{
    use HasApi;

    public function testPjUserCannotTransfer(): void
    {
        $pfUser = $this->createUser([
            'name' => 'User Teste',
            'email' => 'userteste@picpay.com',
            'document' => '123.456.789-09',
            'type' => 'PF',
        ]);

        $pjUser = $this->createUser([
            'name' => 'CNPJ User',
            'email' => 'cnpjuser@picpay.com',
            'document' => '12.113.718/0001-73',
            'type' => 'PJ',
        ]);

        $token = $this->authenticate($pjUser['email'], $pjUser['password']);

        $response = $this->post(
            '/transfer',
            [
                'document' => $pfUser['email'],
                'balance' => 2,
            ],
            ['Authorization' => "Bearer {$token}"]
        );

        $this->assertSame(403, $response->getStatusCode());
    }


    public function testTransferFailsWhenRecipientNotFound(): void
    {
        $pfUser = $this->createUser([
            'name' => 'User Teste',
            'email' => 'userteste@picpay.com',
            'document' => '123.456.789-09',
            'type' => 'PF',
        ]);

        $token = $this->authenticate($pfUser['email'], $pfUser['password']);

        $response = $this->post(
            '/transfer',
            [
                'document' => 'inexistente@picpay.com',
                'balance' => 10,
            ],
            ['Authorization' => "Bearer {$token}"]
        );

        $this->assertSame(404, $response->getStatusCode());
    }

    public function testTransferFailsWhenInsufficientBalance(): void
    {
        $fromUser = $this->createUser([
            'name' => 'Remetente',
            'email' => 'remetente@picpay.com',
            'document' => '123.456.789-09',
            'type' => 'PF',
        ]);

        $toUser = $this->createUser([
            'name' => 'Destinatario',
            'email' => 'destinatario@picpay.com',
            'document' => '12.113.718/0001-73',
            'type' => 'PJ',
        ]);

        $this->setBalance($fromUser['email'], 50.0);

        $token = $this->authenticate($fromUser['email'], $fromUser['password']);

        $response = $this->post(
            '/transfer',
            [
                'document' => $toUser['email'],
                'balance' => 100,
            ],
            ['Authorization' => "Bearer {$token}"]
        );

        $this->assertSame(403, $response->getStatusCode());
    }

    public function testPfUserCanTransferSuccessfully(): void
    {
        $fromUser = $this->createUser([
            'name' => 'Remetente',
            'email' => 'remetente@picpay.com',
            'document' => '123.456.789-09',
            'type' => 'PF',
        ]);

        $toUser = $this->createUser([
            'name' => 'Destinatario',
            'email' => 'destinatario@picpay.com',
            'document' => '12.113.718/0001-73',
            'type' => 'PJ',
        ]);

        $this->setBalance($fromUser['email'], 100.0);
        $this->setBalance($toUser['email'], 20.0);

        $token = $this->authenticate($fromUser['email'], $fromUser['password']);

        $response = $this->post(
            '/transfer',
            [
                'document' => $toUser['email'],
                'balance' => 40,
            ],
            ['Authorization' => "Bearer {$token}"]
        );
        
        $this->assertSame(200, $response->getStatusCode());

        $this->assertEquals(60.0, $this->getBalance($fromUser['email']));
        $this->assertEquals(60.0, $this->getBalance($toUser['email']));
    }

    private function createUser(array $overrides = []): array
    {
        $user = array_merge([
            'name' => 'User Teste',
            'email' => 'userteste@picpay.com',
            'password' => '123456',
            'document' => '123.456.789-09',
            'type' => 'PF',
        ], $overrides);

        $this->post('/user', $user);

        return $user;
    }

    private function setBalance(string $email, float $balance): void
    {
        $user = UserORM::query()->where('email', $email)->firstOrFail();
        AccountORM::query()->where('user_id', $user->id)->update(['balance' => intval($balance * 100)]);
    }

    private function getBalance(string $email): float
    {
        $user = UserORM::query()->where('email', $email)->firstOrFail();
        $balance = (float) AccountORM::query()->where('user_id', $user->id)->value('balance');
        return (float) $balance / 100;
    }
}