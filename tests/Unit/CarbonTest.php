<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;
use Oe2i\Groy\Support\Carbon;

it('extends CarbonImmutable', function (): void {
    $date = Carbon::parse('2026-12-16 14:30:45');

    expect($date)->toBeInstanceOf(CarbonImmutable::class);
});

it('formats datetime as 12-hour string', function (): void {
    $date = Carbon::parse('2026-12-16 14:30:45');

    expect($date->to12HourString())->toBe('2026-12-16 02:30:45 PM');
});

it('formats datetime as 24-hour string', function (): void {
    $date = Carbon::parse('2026-12-16 14:30:45');

    expect($date->to24HourString())->toBe('2026-12-16 14:30:45');
});
