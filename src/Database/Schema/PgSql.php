<?php

declare(strict_types=1);

namespace Groy\Database\Schema;

class PgSql extends Driver
{
    /**
     * {@inheritDoc}
     */
    protected function jsonKeyExpression(string $field, string $key): string
    {
        return "({$field}->>'{$key}')";
    }
}
