<?php

declare(strict_types=1);

namespace Oe2i\Groy\Tests;

use Oe2i\Groy\Providers\GroyServiceProvider;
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
