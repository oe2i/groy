<?php

declare(strict_types=1);

namespace Oe2i\Groy\Providers;

use Illuminate\Support\ServiceProvider;

class GroyServiceProvider extends ServiceProvider
{
    private const string CONFIG_PATH = __DIR__ . '/../../config/groy.php';

    public function register(): void
    {
        $this->mergeConfigFrom(self::CONFIG_PATH, 'groy');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes(
                [
                    self::CONFIG_PATH => config_path('groy.php'),
                ],
                'groy:config',
            );
        }
    }
}
