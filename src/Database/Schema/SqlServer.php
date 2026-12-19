<?php

declare(strict_types=1);

namespace Groy\Database\Schema;

class SqlServer extends Driver
{
    /**
     * {@inheritDoc}
     */
    protected function jsonKeyExpression(string $field, string $key): string
    {
        return "JSON_VALUE({$field}, '$.{$key}')";
    }
}
