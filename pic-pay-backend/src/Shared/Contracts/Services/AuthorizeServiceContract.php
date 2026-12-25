<?php declare(strict_types=1);


namespace Shared\Contracts\Services;


use Api\Application\Entities\Authorization;


interface AuthorizeServiceContract
{

    /**
     * @return Authorization
     */
    public function authorize(): Authorization;

}
