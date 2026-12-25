<?php declare(strict_types=1);

namespace Shared\Services;

use Shared\Contracts\Services\NotifierServiceContract;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

use function Utils\readEnv;



class NotifierService implements NotifierServiceContract
{

    private string $uri;
    private Client $client;


    public function __construct() {
        $this->uri = readEnv('URI_AUTHORIZE');

        $this->client = new Client([
            'base_uri' => $this->uri,
            'timeout' => 5.0,
        ]);
    }


    public function notifier(string $transactionId): bool
    {
        try 
        {
            $response = $this->client->post('notify', [
                'json' => [
                    'transaction_id' => $transactionId,
                ],
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ]
            ]);

            return $response->getStatusCode() == 204;
        }
        catch (ClientException $err)
        {
            return false;
        }

    }

}

