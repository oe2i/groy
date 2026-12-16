<?php

declare(strict_types=1);

namespace Oe2i\Groy\Support\Traits;

use InvalidArgumentException;
use ValueError;

/**
 * @method static non-empty-array<int, static> cases()
 * @method static static from(int|string $value)
 * @method static static|null tryFrom(int|string $value)
 */
trait Enum
{
    /**
     * @return string[]
     */
    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return string[]
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * @return array<int|string, string>
     */
    public static function options(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }

    public static function random(): static
    {
        $cases = self::cases();

        return $cases[array_rand($cases)];
    }

    public static function has(int|string $value): bool
    {
        return self::tryFrom($value) !== null;
    }

    public static function of(int|string $value): static
    {
        try {
            return self::from($value);
        } catch (ValueError $valueError) {
            throw new InvalidArgumentException("Invalid value [{$value}] for enum " . self::class, previous: $valueError);
        }
    }
}
