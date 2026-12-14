<?php

declare(strict_types=1);

use Oe2i\Groy\Support\Debug;

enum DebugSampleEnum: string
{
    case Active = 'active';
}

it('dumps scalar, null, closure, enum, array, and object values in CLI', function (): void {
    ob_start();
    Debug::dump([
        'name' => 'Groy',
        'flag' => true,
        'off' => false,
        'empty' => null,
        'emptyArray' => [],
        'fn' => static fn (): int => 1,
        'enum' => DebugSampleEnum::Active,
    ], 'Title');
    $output = (string) ob_get_clean();

    expect($output)
        ->toContain('Title')
        ->toContain('name: Groy')
        ->toContain('flag: True')
        ->toContain('off: False')
        ->toContain('empty: Null')
        ->toContain('emptyArray: []')
        ->toContain('fn: Closure')
        ->toContain('enum: ' . DebugSampleEnum::class . '::Active');
});

it('handles private, protected, uninitialized, and circular object properties in CLI', function (): void {
    $obj = new class
    {
        public string $pub = 'public';

        protected string $prot = 'protected';

        private string $priv = 'private';

        public string $uninit;

        public ?object $self = null;

        public function readPrivate(): string
        {
            return $this->priv;
        }
    };
    $obj->self = $obj;

    ob_start();
    Debug::dump($obj);
    $output = (string) ob_get_clean();

    expect($output)
        ->toContain('pub: public')
        ->toContain('prot: protected')
        ->toContain('priv: private')
        ->toContain('uninit: uninitialized')
        ->toContain('*RECURSION');
});

it('renders HTML with escaping for scalars, arrays, closures, enums, and objects', function (): void {
    $obj = new class
    {
        public string $pub = '<script>alert(1)</script>';

        protected string $prot = 'protected';

        private string $priv = 'private';

        public string $uninit;

        public ?object $self = null;

        public function readPrivate(): string
        {
            return $this->priv;
        }
    };
    $obj->self = $obj;

    $html = Debug::render([
        'str' => '<b>bold</b>',
        'num' => 42,
        'bool' => true,
        'null' => null,
        'fn' => static fn (): int => 1,
        'enum' => DebugSampleEnum::Active,
        'nested' => ['a' => 1],
        'obj' => $obj,
    ], '<Title>');

    expect($html)
        ->toContain('&lt;Title&gt;')
        ->toContain('&lt;b&gt;bold&lt;/b&gt;')
        ->toContain('&lt;script&gt;alert(1)&lt;/script&gt;')
        ->toContain('42')
        ->toContain('True')
        ->toContain('Null')
        ->toContain('Closure')
        ->toContain(DebugSampleEnum::class . '::Active')
        ->toContain('prot →')
        ->toContain('priv →')
        ->toContain('uninitialized')
        ->toContain('*RECURSION');

    expect(Debug::render(true))->toContain('Boolean: ')
        ->and(Debug::render(static fn (): int => 1))->toContain('Closure')
        ->and(Debug::render(DebugSampleEnum::Active))->toContain(DebugSampleEnum::class . '::Active');
});

it('builds a trace array', function (): void {
    expect(Debug::trace('file.php', 42))->toBe([
        'file' => 'file.php',
        'line' => 42,
    ]);
});

it('returns true from ensure when class or function exists', function (): void {
    expect(Debug::ensure(Debug::class, 'CLASS'))->toBeTrue()
        ->and(Debug::ensure('strlen', 'FUNCTION'))->toBeTrue();
});

it('renders resource fallback in CLI and HTML', function (): void {
    $resource = fopen('php://memory', 'r');
    expect($resource)->not->toBeFalse();

    ob_start();
    Debug::dump($resource);
    $cli = (string) ob_get_clean();

    $html = Debug::render(['res' => $resource]);

    if (is_resource($resource)) {
        fclose($resource);
    }

    expect($cli)->toContain('resource (stream)')
        ->and($html)->toContain('resource (stream)');
});

it('outputs and terminates on exit, oversight, ensure failure, and unreachable methods', function (Closure $callback, string $expected): void {
    Debug::onExit(static function (): never {
        throw new RuntimeException('terminated');
    });

    try {
        ob_start();
        expect($callback)->toThrow(RuntimeException::class, 'terminated');
        $rendered = (string) ob_get_clean();
    } finally {
        Debug::onExit(null);
    }

    expect($rendered)->toContain($expected);
})->with([
    'exit with default title' => [static fn (): never => Debug::exit('bye', ''), 'Groy'],
    'oversight with list extra and trace' => [static fn (): never => Debug::oversight('Label', 'Msg', ['a', 'b'], Debug::trace('app.php', 10)), 'app.php:10'],
    'oversight with associative extra and closure' => [static fn (): never => Debug::oversight('Label', 'Msg', ['fn' => static fn (): int => 1, 'obj' => new stdClass]), 'fn:'],
    'ensure missing class' => [static fn (): bool => Debug::ensure('MissingClassName', 'CLASS'), 'Class Unavailable!'],
    'unreachable instance method' => [static fn (): mixed => (new Debug)->missingMethod(), 'Method Unreachable'],
    'unreachable static method' => [static fn (): mixed => Debug::missingStaticMethod(), 'Static: Method Unreachable'],
]);
