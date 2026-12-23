<?php declare(strict_types=1);

namespace Tests\Mocks;

use Api\Application\Contracts\Services\AuthorizeServiceContract;
use Api\Application\Entities\Authorization;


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
