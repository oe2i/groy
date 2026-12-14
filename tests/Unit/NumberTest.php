<?php

declare(strict_types=1);

use Oe2i\Groy\Support\Number;

it('defaults to ₦when no currency is specified', function (): void {
    expect(Number::toAmount(2500.75))->toBe([
        'words' => 'Two thousand, five hundred naira and seventy-five kobo only',
        'figures' => '₦2,500.75',
    ]);
});

it('uses the configured default currency', function (): void {
    config()->set('groy.currency', 'GBP');

    expect(Number::toAmount(10.5))->toBe([
        'words' => 'Ten pounds and fifty pence only',
        'figures' => '£10.50',
    ]);
});

it('formats amount in words and figures for USD', function (): void {
    expect(Number::toAmount(1234.56, 'USD'))->toBe([
        'words' => 'One thousand, two hundred and thirty-four dollars and fifty-six cents only',
        'figures' => '$1,234.56',
    ]);
});

it('handles singular and plural currency units', function (): void {
    expect(Number::toAmountInWords(1, 'USD'))
        ->toBe('One dollar only')
        ->and(Number::toAmountInWords(1.01, 'USD'))
        ->toBe('One dollar and one cent only')
        ->and(Number::toAmountInWords(2.05, 'USD'))
        ->toBe('Two dollars and five cents only')
        ->and(Number::toAmountInWords(0.5, 'USD'))
        ->toBe('Fifty cents only');
});

it('formats a zero amount in words', function (): void {
    expect(Number::toAmountInWords(0, 'USD'))->toBe('Zero dollars only');
});

it('supports different currencies including NGN, GBP, EUR, and JPY', function (): void {
    expect(Number::toAmount(2500.75, 'NGN'))
        ->toBe([
            'words' => 'Two thousand, five hundred naira and seventy-five kobo only',
            'figures' => '₦2,500.75',
        ])
        ->and(Number::toAmountInWords(1.01, 'GBP'))
        ->toBe('One pound and one penny only')
        ->and(Number::toAmountInWords(2.02, 'GBP'))
        ->toBe('Two pounds and two pence only')
        ->and(Number::toAmountInWords(100, 'EUR'))
        ->toBe('One hundred euros only')
        ->and(Number::toAmountInWords(1000, 'JPY'))
        ->toBe('One thousand yen only')
        ->and(Number::toAmountInWords(1000.6, 'JPY'))
        ->toBe('One thousand and one yen only')
        ->and(Number::toAmountInFigures(1000, 'JPY'))
        ->toBe('¥1,000');
});

it('supports omitting only when requested', function (): void {
    expect(Number::toAmountInWords(500, 'USD', only: false))
        ->toBe('Five hundred dollars')
        ->and(Number::toAmount(500.25, 'USD', only: false)['words'])
        ->toBe('Five hundred dollars and twenty-five cents');
});

it('handles negative amounts and both formatted and unformatted inputs', function (): void {
    expect(Number::toAmountInWords(-42.5, 'USD'))
        ->toBe('Minus forty-two dollars and fifty cents only')
        ->and(Number::toAmountInWords('1234.56', 'USD'))
        ->toBe('One thousand, two hundred and thirty-four dollars and fifty-six cents only')
        ->and(Number::toAmountInFigures('1234.56', 'USD'))
        ->toBe('$1,234.56')
        ->and(Number::toAmountInWords('1,234.56', 'USD'))
        ->toBe('One thousand, two hundred and thirty-four dollars and fifty-six cents only')
        ->and(Number::toAmountInFigures('1,234.56', 'USD'))
        ->toBe('$1,234.56')
        ->and(Number::toAmountInWords('.5', 'USD'))
        ->toBe('Fifty cents only')
        ->and(Number::toAmountInWords('1.999', 'USD'))
        ->toBe('Two dollars only');
});

it('preserves exact cent precision beyond 90 trillion', function (): void {
    expect(Number::toAmount('100000000000000.01', 'USD'))->toBe([
        'words' => 'One hundred trillion dollars and one cent only',
        'figures' => '$100,000,000,000,000.01',
    ]);
});

it('falls back gracefully for unknown currency codes', function (): void {
    expect(Number::toAmountInWords(10.25, 'XYZ'))->toBe('Ten XYZ and twenty-five cents only');
});

it('throws an exception for invalid numeric input', function (): void {
    Number::toAmount('not-a-number', 'USD');
})->throws(InvalidArgumentException::class);

it('converts input', function (int|float|string $input, string $currency, string $expectedWords, string $expectedFigures): void {
    expect(Number::toAmount($input, $currency))->toBe([
        'words' => $expectedWords,
        'figures' => $expectedFigures,
    ]);
})->with([
    '0 (NGN) => ₦0.00 | Zero naira only' => [0, 'NGN', 'Zero naira only', '₦0.00'],
    '0.05 (NGN) => ₦0.05 | Five kobo only' => [0.05, 'NGN', 'Five kobo only', '₦0.05'],
    '1 (NGN) => ₦1.00 | One naira only' => [1, 'NGN', 'One naira only', '₦1.00'],
    '1.01 (USD) => $1.01 | One dollar and one cent only' => [1.01, 'USD', 'One dollar and one cent only', '$1.01'],
    '15.5 (USD) => $15.50 | Fifteen dollars and fifty cents only' => [15.5, 'USD', 'Fifteen dollars and fifty cents only', '$15.50'],
    '99.99 (GBP) => £99.99 | Ninety-nine pounds and ninety-nine pence only' => [99.99, 'GBP', 'Ninety-nine pounds and ninety-nine pence only', '£99.99'],
    '"1234.56" (USD) => $1,234.56 | One thousand, two hundred and thirty-four dollars and fifty-six cents only' => [
        '1234.56',
        'USD',
        'One thousand, two hundred and thirty-four dollars and fifty-six cents only',
        '$1,234.56',
    ],
    '"1,234,567.89" (NGN) => ₦1,234,567.89 | One million, two hundred and thirty-four thousand, five hundred and sixty-seven naira and eighty-nine kobo only' => [
        '1,234,567.89',
        'NGN',
        'One million, two hundred and thirty-four thousand, five hundred and sixty-seven naira and eighty-nine kobo only',
        '₦1,234,567.89',
    ],
    '-250.75 (EUR) => -€250.75 | Minus two hundred and fifty euros and seventy-five cents only' => [
        -250.75,
        'EUR',
        'Minus two hundred and fifty euros and seventy-five cents only',
        '-€250.75',
    ],
    '50000 (JPY) => ¥50,000 | Fifty thousand yen only' => [50000, 'JPY', 'Fifty thousand yen only', '¥50,000'],
    '"999999999999999.99" (USD) => $999,999,999,999,999.99 | Nine hundred and ninety-nine trillion... only' => [
        '999999999999999.99',
        'USD',
        'Nine hundred and ninety-nine trillion, nine hundred and ninety-nine billion, nine hundred and ninety-nine million, nine hundred and ninety-nine thousand, nine hundred and ninety-nine dollars and ninety-nine cents only',
        '$999,999,999,999,999.99',
    ],
]);

it('formats 145872.45 (NGN) => ₦145,872.45 | One hundred and forty-five thousand, eight hundred and seventy-two naira and forty-five kobo only', function (): void {
    expect(Number::toAmount(145872.45))->toBe([
        'words' => 'One hundred and forty-five thousand, eight hundred and seventy-two naira and forty-five kobo only',
        'figures' => '₦145,872.45',
    ]);
});

it('formats amount in title case words keeping and lowercase', function (): void {
    expect(Number::toAmountInTitleCase(1234.56, 'USD'))
        ->toBe('One Thousand, Two Hundred and Thirty-Four Dollars and Fifty-Six Cents Only')
        ->and(Number::toAmountInTitleCase(145872.45))
        ->toBe('One Hundred and Forty-Five Thousand, Eight Hundred and Seventy-Two Naira and Forty-Five Kobo Only')
        ->and(Number::toAmountInTitleCase(500, 'USD', only: false))
        ->toBe('Five Hundred Dollars');
});
