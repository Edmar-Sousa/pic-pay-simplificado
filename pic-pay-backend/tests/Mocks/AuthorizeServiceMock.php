<?php declare(strict_types=1);

namespace Tests\Mocks;

use Api\Application\Entities\Authorization;
use Shared\Contracts\Services\AuthorizeServiceContract;

class AuthorizeServiceMock implements AuthorizeServiceContract
{


    /**
     * @return Authorization
     */
    public function authorize(): Authorization
    {
        return new Authorization(
            status: 'success',
            data: (object) [
                'authorization' => true
            ]
        );
    }

}
