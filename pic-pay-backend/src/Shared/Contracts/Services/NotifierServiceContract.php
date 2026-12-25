<?php declare(strict_types=1);

namespace Shared\Contracts\Services;



interface NotifierServiceContract
{

    public function notifier(string $transactionId): bool;

}

