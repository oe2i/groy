<?php

declare(strict_types=1);

namespace Groy\Tests;

use Groy\Providers\GroyServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            GroyServiceProvider::class,
        ];
    }
}
