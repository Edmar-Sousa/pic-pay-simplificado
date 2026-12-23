<?php declare(strict_types=1);

namespace Api\Application\Services;

use Api\Application\Contracts\Services\AuthorizeServiceContract;

use function Api\Utils\readEnv;


class AuthorizeService implements AuthorizeServiceContract
{

    private string $uri;


    public function __construct()
    {
        $this->uri = readEnv('URI_AUTHORIZE');
    }


    public function authorize(): void
    {
        
    }

}
