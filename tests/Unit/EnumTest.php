<?php

declare(strict_types=1);

use Oe2i\Groy\Support\Traits\Enum;

enum SampleStatus: string
{
    use Enum;

    case Pending = 'pending';
    case Active = 'active';
}

it('returns enum values as an array', function (): void {
    expect(SampleStatus::toArray())->toBe(['pending', 'active']);
});

it('returns enum case names', function (): void {
    expect(SampleStatus::names())->toBe(['Pending', 'Active']);
});

it('returns enum options keyed by value', function (): void {
    expect(SampleStatus::options())->toBe([
        'pending' => 'Pending',
        'active' => 'Active',
    ]);
});

it('returns a random enum case', function (): void {
    expect(SampleStatus::random())->toBeInstanceOf(SampleStatus::class);
});

it('checks whether a value exists on the enum', function (): void {
    expect(SampleStatus::has('pending'))->toBeTrue()
        ->and(SampleStatus::has('unknown'))->toBeFalse();
});

it('resolves an enum case from a valid value', function (): void {
    expect(SampleStatus::of('active'))->toBe(SampleStatus::Active);
});

it('throws InvalidArgumentException when resolving an invalid value', function (): void {
    expect(static fn (): SampleStatus => SampleStatus::of('invalid'))
        ->toThrow(InvalidArgumentException::class, 'Invalid value [invalid] for enum SampleStatus');
});
