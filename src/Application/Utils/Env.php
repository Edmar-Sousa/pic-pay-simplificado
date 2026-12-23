<?php declare(strict_types=1);

namespace Api\Application\Utils;

use RuntimeException;


function readEnv(string $key): string
{
    $envVar = (string) $_ENV[$key] ?? null;

    if (!$envVar)
        throw new RuntimeException("Env var $key not defined");

    return $envVar;
}
