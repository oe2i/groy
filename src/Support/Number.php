<?php

declare(strict_types=1);

namespace Oe2i\Groy\Support;

use Illuminate\Support\Number as IlluminateNumber;
use InvalidArgumentException;

use function is_float;
use function is_int;
use function is_string;

final class Number extends IlluminateNumber
{
    /**
     * Currency unit definitions: [majorSingular, majorPlural, minorSingular, minorPlural, decimals].
     *
     * @var array<string, array{0: string, 1: string, 2: string, 3: string, 4: int}>
     */
    private const array CURRENCY_UNITS = [
        'AED' => ['dirham', 'dirhams', 'fils', 'fils', 2],
        'AUD' => ['dollar', 'dollars', 'cent', 'cents', 2],
        'CAD' => ['dollar', 'dollars', 'cent', 'cents', 2],
        'CHF' => ['franc', 'francs', 'rappen', 'rappen', 2],
        'CNY' => ['yuan', 'yuan', 'fen', 'fen', 2],
        'EUR' => ['euro', 'euros', 'cent', 'cents', 2],
        'GBP' => ['pound', 'pounds', 'penny', 'pence', 2],
        'GHS' => ['cedi', 'cedis', 'pesewa', 'pesewas', 2],
        'INR' => ['rupee', 'rupees', 'paisa', 'paise', 2],
        'JPY' => ['yen', 'yen', 'sen', 'sen', 0],
        'KES' => ['shilling', 'shillings', 'cent', 'cents', 2],
        'NGN' => ['naira', 'naira', 'kobo', 'kobo', 2],
        'SAR' => ['riyal', 'riyals', 'halala', 'halalas', 2],
        'USD' => ['dollar', 'dollars', 'cent', 'cents', 2],
        'ZAR' => ['rand', 'rand', 'cent', 'cents', 2],
    ];

    /**
     * @return array{words: string, figures: string}
     */
    public static function toAmount(int|float|string $number, ?string $in = null, ?string $locale = null, bool $only = true): array
    {
        return [
            'words' => self::toAmountInWords($number, $in, $locale, $only),
            'figures' => self::toAmountInFigures($number, $in, $locale),
        ];
    }

    public static function toAmountInFigures(int|float|string $number, ?string $in = null, ?string $locale = null): string
    {
        $normalized = self::normalizeAmount($number);
        $currency = self::resolveCurrency($in);
        [, , , , $decimals] = self::currencyUnits($currency);

        $isNegative = str_starts_with($normalized, '-');
        $unsigned = $isNegative ? mb_substr($normalized, 1) : $normalized;

        [$intPart, $fracPart] = self::splitAndRound($unsigned, $decimals);

        $formattedNumber = number_format($intPart);

        if ($decimals > 0) {
            $formattedNumber .= '.' . mb_str_pad((string) $fracPart, $decimals, '0', STR_PAD_LEFT);
        }

        if ($currency === 'NGN') {
            $formatted = '₦' . $formattedNumber;
        } else {
            $zeroPattern = $decimals > 0 ? '0.' . str_repeat('0', $decimals) : '0';
            $template = (string) self::currency(number: 0, in: $currency, locale: $locale, precision: $decimals);
            $formatted = str_replace($zeroPattern, $formattedNumber, $template);
        }

        return $isNegative && ($intPart > 0 || $fracPart > 0) ? '-' . $formatted : $formatted;
    }

    public static function toAmountInWords(int|float|string $number, ?string $in = null, ?string $locale = null, bool $only = true): string
    {
        $normalized = self::normalizeAmount($number);
        $currency = self::resolveCurrency($in);
        [$majorSingular, $majorPlural, $minorSingular, $minorPlural, $decimals] = self::currencyUnits($currency);

        $isNegative = str_starts_with($normalized, '-');
        $unsigned = $isNegative ? mb_substr($normalized, 1) : $normalized;

        [$intPart, $fracPart] = self::splitAndRound($unsigned, $decimals);

        $majorUnit = $intPart === 1 ? $majorSingular : $majorPlural;
        $minorUnit = $fracPart === 1 ? $minorSingular : $minorPlural;

        if ($intPart === 0 && $fracPart === 0) {
            $words = self::spellInteger($intPart) . ' ' . $majorPlural;
        } elseif ($intPart > 0 && $fracPart === 0) {
            $words = self::spellInteger($intPart) . ' ' . $majorUnit;
        } elseif ($intPart === 0) {
            $words = self::spellInteger($fracPart) . ' ' . $minorUnit;
        } else {
            $words = self::spellInteger($intPart) . ' ' . $majorUnit . ' and ' . self::spellInteger($fracPart) . ' ' . $minorUnit;
        }

        if ($isNegative && ($intPart > 0 || $fracPart > 0)) {
            $words = 'minus ' . $words;
        }

        if ($only) {
            $words .= ' only';
        }

        return ucfirst($words);
    }

    public static function toAmountInTitleCase(int|float|string $number, ?string $in = null, ?string $locale = null, bool $only = true): string
    {
        $words = self::toAmountInWords($number, $in, $locale, $only);

        return (string) preg_replace_callback(
            '/\b[a-z]+\b/i',
            static fn (array $matches): string => mb_strtolower($matches[0]) === 'and' ? 'and' : ucfirst($matches[0]),
            $words,
        );
    }

    private static function spellInteger(int $number): string
    {
        if ($number === 0) {
            return 'zero';
        }

        $scales = [
            1_000_000_000_000_000_000 => 'quintillion',
            1_000_000_000_000_000 => 'quadrillion',
            1_000_000_000_000 => 'trillion',
            1_000_000_000 => 'billion',
            1_000_000 => 'million',
            1_000 => 'thousand',
        ];

        $parts = [];
        $remaining = $number;

        foreach ($scales as $divisor => $label) {
            if ($remaining >= $divisor) {
                $chunk = intdiv($remaining, $divisor);
                $remaining %= $divisor;
                $parts[] = self::spellChunk($chunk) . ' ' . $label;
            }
        }

        if ($remaining > 0) {
            $chunkWords = self::spellChunk($remaining);

            if ($parts !== [] && $remaining < 100) {
                return implode(', ', $parts) . ' and ' . $chunkWords;
            }

            $parts[] = $chunkWords;
        }

        return implode(', ', $parts);
    }

    private static function spellChunk(int $number): string
    {
        $ones = [
            0 => '',
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
            6 => 'six',
            7 => 'seven',
            8 => 'eight',
            9 => 'nine',
            10 => 'ten',
            11 => 'eleven',
            12 => 'twelve',
            13 => 'thirteen',
            14 => 'fourteen',
            15 => 'fifteen',
            16 => 'sixteen',
            17 => 'seventeen',
            18 => 'eighteen',
            19 => 'nineteen',
        ];
        $tens = [
            2 => 'twenty',
            3 => 'thirty',
            4 => 'forty',
            5 => 'fifty',
            6 => 'sixty',
            7 => 'seventy',
            8 => 'eighty',
            9 => 'ninety',
        ];

        $parts = [];
        $hundreds = intdiv($number, 100);
        $remainder = $number % 100;

        if ($hundreds > 0) {
            $parts[] = $ones[$hundreds] . ' hundred';
        }

        if ($remainder > 0) {
            $underHundred = $remainder < 20
                ? $ones[$remainder]
                : $tens[intdiv($remainder, 10)] . ($remainder % 10 > 0 ? '-' . $ones[$remainder % 10] : '');

            $parts[] = $hundreds > 0 ? 'and ' . $underHundred : $underHundred;
        }

        return implode(' ', $parts);
    }

    /**
     * @return array{0: int, 1: int}
     */
    private static function splitAndRound(string $unsigned, int $decimals): array
    {
        $parts = explode('.', $unsigned, 2);
        $intPart = (int) ($parts[0] !== '' ? $parts[0] : '0');
        $fracStr = $parts[1] ?? '';

        if ($decimals === 0) {
            if ($fracStr !== '' && (int) $fracStr[0] >= 5) {
                $intPart++;
            }

            return [$intPart, 0];
        }

        $padded = mb_str_pad($fracStr, $decimals + 1, '0');
        $kept = (int) mb_substr($padded, 0, $decimals);
        $nextDigit = (int) $padded[$decimals];

        if ($nextDigit >= 5) {
            $kept++;
            $limit = 10 ** $decimals;

            if ($kept >= $limit) {
                return [$intPart + 1, 0];
            }
        }

        return [$intPart, $kept];
    }

    private static function normalizeAmount(int|float|string $number): string
    {
        if (is_int($number) || is_float($number)) {
            return (string) $number;
        }

        $cleaned = str_replace([',', ' '], '', mb_trim($number));

        throw_if($cleaned === '' || ! is_numeric($cleaned), InvalidArgumentException::class, "Invalid numeric amount: [{$number}].");

        return $cleaned;
    }

    private static function resolveCurrency(?string $currency): string
    {
        if ($currency !== null && $currency !== '') {
            return mb_strtoupper($currency);
        }

        $configured = function_exists('config') ? config('groy.currency', 'NGN') : 'NGN';

        return mb_strtoupper(is_string($configured) && $configured !== '' ? $configured : 'NGN');
    }

    /**
     * @return array{0: string, 1: string, 2: string, 3: string, 4: int}
     */
    private static function currencyUnits(string $currency): array
    {
        return self::CURRENCY_UNITS[$currency] ?? [$currency, $currency, 'cent', 'cents', 2];
    }
}
