<?php

declare(strict_types=1);

namespace Groy\Database\Schema;

class Sqlite extends Driver
{
    /**
     * {@inheritDoc}
     */
    protected function jsonKeyExpression(string $field, string $key): string
    {
        return "json_extract(\"{$field}\", '$.{$key}')";
    }
}
