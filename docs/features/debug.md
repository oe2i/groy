# Debug

`Oe2i\Groy\Support\Debug` provides formatted variable dumping (CLI plain text or escaped HTML), execution-terminating oversight helpers, and existence checks.

## Usage

### Dumping Variables

```php
use Oe2i\Groy\Support\Debug;

Debug::dump(['name' => 'Groy', 'active' => true], 'Payload');
```

- In CLI (`PHP_SAPI === 'cli'`), `Debug::dump()` outputs indented plain text.
- In web/HTTP contexts, it outputs styled, HTML-escaped markup.
- To get the HTML string directly without echoing, use `Debug::render($var, $title)`.

### Dump and Exit

```php
Debug::exit($data, 'Groy');
```

### Oversight & Trace

```php
$trace = Debug::trace(__FILE__, __LINE__);
Debug::oversight('Config', 'Missing key', ['key' => 'currency'], $trace);
```

### Ensuring a Class or Function Exists

```php
Debug::ensure(MyService::class, 'CLASS');
Debug::ensure('my_helper', 'FUNCTION');
```
