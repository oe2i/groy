# Number

`Oe2i\Groy\Support\Number` extends `Illuminate\Support\Number`, adding expressive currency formatting in both figures and words.

```php
use Oe2i\Groy\Support\Number;
```

---

## Features

- **`toAmount()`** — Returns both `'words'` and `'figures'` in a single array.
- **`toAmountInFigures()`** — Formats a number as a currency string with symbol and grouping.
- **`toAmountInWords()`** — Converts a numeric amount into spelled-out currency words.
- **`toAmountInTitleCase()`** — Converts a numeric amount into title-cased currency words (keeping `"and"` lowercase).

All methods default to the configured `groy.currency` (defaults to `NGN`) when `$in` is `null`.

### Supported Currencies

`AED`, `AUD`, `CAD`, `CHF`, `CNY`, `EUR`, `GBP`, `GHS`, `INR`, `JPY`, `KES`, `NGN`, `SAR`, `USD`, `ZAR`

---

## Examples

### `toAmount`

Returns an associative array containing both `words` and `figures`.

```php
Number::toAmount(1500.50);
// [
//     'words' => 'One thousand five hundred naira and fifty kobo only',
//     'figures' => '₦1,500.50',
// ]

Number::toAmount(1500.50, in: 'USD');
// [
//     'words' => 'One thousand five hundred dollars and fifty cents only',
//     'figures' => '$1,500.50',
// ]
```

### `toAmountInFigures`

Formats an `int`, `float`, or numeric `string` into a currency figure string.

```php
Number::toAmountInFigures(25000);
// '₦25,000.00'

Number::toAmountInFigures(1234.5, in: 'GBP');
// '£1,234.50'

Number::toAmountInFigures(-500, in: 'USD');
// '-$500.00'

Number::toAmountInFigures(1000, in: 'JPY');
// '¥1,000'
```

### `toAmountInWords`

Spells out the major and minor currency units in sentence case.

```php
Number::toAmountInWords(1500.50);
// 'One thousand five hundred naira and fifty kobo only'

Number::toAmountInWords(1500.50, only: false);
// 'One thousand five hundred naira and fifty kobo'

Number::toAmountInWords(1.01, in: 'USD');
// 'One dollar and one cent only'

Number::toAmountInWords(0.75, in: 'EUR');
// 'Seventy-five cents only'

Number::toAmountInWords(-42.10, in: 'GBP');
// 'Minus forty-two pounds and ten pence only'
```

### `toAmountInTitleCase`

Formats the spelled-out amount in title case while keeping `"and"` lowercase.

```php
Number::toAmountInTitleCase(1500.50);
// 'One Thousand Five Hundred Naira and Fifty Kobo Only'

Number::toAmountInTitleCase(1500.50, in: 'USD', only: false);
// 'One Thousand Five Hundred Dollars and Fifty Cents'
```
