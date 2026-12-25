<?php declare(strict_types=1);

namespace Utils;

use RuntimeException;


function readEnv(string $key): string
{
    $envVar = $_ENV[$key] ?? null;

    if (!$envVar)
        throw new RuntimeException("Env var $key not defined");

    return $envVar;
}
