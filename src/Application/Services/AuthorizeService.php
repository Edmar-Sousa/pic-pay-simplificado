<?php declare(strict_types=1);

namespace Api\Application\Services;

use Api\Application\Contracts\Services\AuthorizeServiceContract;

use Api\Application\Entities\Authorization;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Psr7\Exception\TimeoutException;
use function Api\Utils\readEnv;


class AuthorizeService implements AuthorizeServiceContract
{

    private string $uri;
    private Client $client;



    public function __construct()
    {
        $this->uri = readEnv('URI_AUTHORIZE');


        $this->client = new Client([
            'base_uri' => $this->uri,
            'timeout' => 5.0,
        ]);
    }


    /**
     * @var object{
     *  status: string,
     *  data: object{
     *      authorization: bool
     *  }
     * }
     */
    private function parseBody(string $body): object
    {
        return json_decode($body);
    }


    /**
     * @return Authorization
     */
    public function authorize(): Authorization
    {
        try 
        {
            $response = $this->client->get('authorize');
            $body = $this->parseBody($response->getBody()->getContents());

            return new Authorization(
                status: $body->status,
                data: $body->data,
            );
        } 
        catch (ClientException $err) 
        {
            $body = $this->parseBody($err->getResponse()->getBody()->getContents());

            return new Authorization(
                status: $body->status,
                data: $body->data,
            );
        } 
        catch (Exception $err) 
        {
            return new Authorization(
                status: 'fail',
                data: (object) [
                    'authorization' => false
                ]
            );
        } 
    }

}
