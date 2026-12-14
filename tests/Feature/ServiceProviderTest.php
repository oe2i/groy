<?php

declare(strict_types=1);

use Oe2i\Groy\Providers\GroyServiceProvider;

it('boots the package service provider', function (): void {
    expect(app()->getProvider(GroyServiceProvider::class))
        ->toBeInstanceOf(GroyServiceProvider::class);
});
