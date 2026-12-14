<?php

declare(strict_types=1);

namespace Oe2i\Groy\Support;

use Closure;
use ReflectionFunction;
use ReflectionObject;
use UnitEnum;

class Debug
{
    /** @var array<int, true> */
    private static array $visitedObjects = [];

    private static ?Closure $terminator = null;

    /**
     * Handle undefined instance method calls.
     *
     * @param  array<int, mixed>  $argument
     */
    public function __call(string $method, array $argument): never
    {
        $caller = self::class . '→' . $method . '()';

        self::oversight(self::class, 'Method Unreachable', $caller);
    }

    /**
     * Handle undefined static method calls.
     *
     * @param  array<int, mixed>  $argument
     */
    public static function __callStatic(string $method, array $argument): never
    {
        $caller = self::class . '::' . $method . '()';

        self::oversight(self::class, 'Static: Method Unreachable', $caller);
    }

    /**
     * Dump a variable as formatted HTML (or plain text in CLI).
     */
    public static function dump(mixed $var, ?string $title = null): void
    {
        self::$visitedObjects = [];

        if (PHP_SAPI === 'cli') {
            self::dumpCli($var, $title);

            return;
        }

        echo self::render($var, $title); // @codeCoverageIgnore
    }

    /**
     * Render a variable as formatted HTML.
     */
    public static function render(mixed $var, ?string $title = null): string
    {
        self::$visitedObjects = [];

        $o = '<div style="' . self::style('container') . '">';

        if ($title !== null && $title !== '') {
            $o .= '<strong style="' . self::style('title') . '">' . self::escape($title) . '</strong> ';
        }

        $o .= match (true) {
            is_bool($var) => self::boolean($var),
            is_array($var) => self::array($var),
            $var instanceof Closure => self::value($var),
            is_object($var) => self::object($var),
            default => self::value($var),
        };

        $o .= '</div>';

        return $o;
    }

    public static function onExit(?Closure $terminator): void
    {
        self::$terminator = $terminator;
    }

    /**
     * Dump a variable and terminate execution.
     */
    public static function exit(mixed $var, string $title = 'Groy'): never
    {
        if ($title === '') {
            $title = 'Groy';
        }

        self::dump($var, $title);

        if (self::$terminator instanceof Closure) {
            (self::$terminator)();
        }

        exit; // @codeCoverageIgnore
    }

    /**
     * Build a file and line trace array.
     *
     * @return array{file: string, line: int}
     */
    public static function trace(string $file, int $line): array
    {
        return ['file' => $file, 'line' => $line];
    }

    /**
     * Display an oversight error message and terminate execution.
     *
     * @param  array{file: string, line: int}|null  $trace
     */
    public static function oversight(string $label, string $message, mixed $extra = null, ?array $trace = null): never
    {
        $labelPrefix = 'Groy';

        if (! str_contains($label, $labelPrefix)) {
            $label = $labelPrefix . ' • ' . $label;
        }

        $e = '<strong>' . self::escape(ucwords($label)) . '</strong> | ' . self::escape($message);

        if ($extra !== null && $extra !== '') {
            if (is_array($extra)) {
                if (array_is_list($extra)) {
                    $extra = implode(' • ', array_map(
                        static fn (mixed $item): string => is_scalar($item) ? (string) $item : get_debug_type($item),
                        $extra
                    ));
                } else {
                    $parts = [];
                    foreach ($extra as $key => $val) {
                        if ($val instanceof Closure) {
                            $val = self::closure($val);
                        } elseif (! is_scalar($val)) {
                            $val = get_debug_type($val);
                        }
                        $parts[] = $key . ': ' . $val;
                    }
                    $extra = implode(' • ', $parts);
                }
            }

            if (is_string($extra) || is_int($extra) || is_float($extra)) {
                $e .= ' → [<em>' . self::escape((string) $extra) . '</em>]';
            }
        }

        if ($trace !== null) {
            $e .= ' <br><span style="color: red;"> {' . self::escape($trace['file']) . ':' . $trace['line'] . '}</span>';
        }

        self::exit($e);
    }

    /**
     * Report when a class or function is unavailable.
     */
    public static function ensure(string $caller, string $type, ?string &$file = null): bool
    {
        if (
            ($type === 'CLASS' && ! class_exists($caller))
            || ($type === 'FUNCTION' && ! function_exists($caller))
        ) {
            self::oversight($caller, ucfirst(strtolower($type)) . ' Unavailable!', $file);
        }

        return true;
    }

    protected static function value(mixed $value): string
    {
        if (is_string($value) || is_int($value) || is_float($value)) {
            return '<span style="' . self::style('content') . '">' . self::escape((string) $value) . '</span>';
        }

        if (is_bool($value)) {
            return '<span style="' . self::style('content') . '">' . ($value ? 'True' : 'False') . '</span>';
        }

        if (is_null($value)) {
            return '<span style="' . self::style('content') . '">Null</span>';
        }

        if (is_array($value)) {
            return self::array($value);
        }

        if ($value instanceof Closure) {
            return '<span style="' . self::style('content') . '">Closure</span>';
        }

        if ($value instanceof UnitEnum) {
            return '<span style="' . self::style('content') . '">' . self::escape($value::class . '::' . $value->name) . '</span>';
        }

        if (is_object($value)) {
            return self::object($value);
        }

        return '<span style="' . self::style('content') . '">' . self::escape(get_debug_type($value)) . '</span>';
    }

    protected static function boolean(bool $var): string
    {
        return '<strong style="' . self::style('key') . '">Boolean: </strong>' . self::value($var);
    }

    /**
     * @param  array<mixed>  $var
     */
    protected static function array(array $var): string
    {
        $o = '<em style="' . self::style('label') . '">is_array</em>';
        $o .= '<div style="' . self::style('partition') . '">';

        foreach ($var as $key => $value) {
            $o .= '<div><strong style="' . self::style('key') . '">' . self::escape((string) $key) . ': </strong>' . self::value($value) . '</div>';
        }

        $o .= '</div>';

        return $o;
    }

    protected static function object(object $var): string
    {
        if ($var instanceof UnitEnum) {
            return self::value($var);
        }

        $id = spl_object_id($var);

        if (isset(self::$visitedObjects[$id])) {
            return '<em style="' . self::style('label') . '">*RECURSION (' . self::escape($var::class) . ')*</em>';
        }

        self::$visitedObjects[$id] = true;

        $o = '<em style="' . self::style('label') . '">is_object (' . self::escape($var::class) . ')</em>';
        $o .= '<div style="' . self::style('partition') . '">';

        $reflection = new ReflectionObject($var);

        foreach ($reflection->getProperties() as $property) {
            $name = $property->getName();

            if (! $property->isInitialized($var)) {
                $o .= '<div><strong style="' . self::style('key') . '">' . self::escape($name) . ' → </strong><em style="' . self::style('label') . '">uninitialized</em></div>';

                continue;
            }

            $o .= '<div><strong style="' . self::style('key') . '">' . self::escape($name) . ' → </strong>' . self::value($property->getValue($var)) . '</div>';
        }

        $o .= '</div>';

        return $o;
    }

    private static function dumpCli(mixed $var, ?string $title): void
    {
        if ($title !== null && $title !== '') {
            echo $title . PHP_EOL;
        }

        echo self::formatCli($var) . PHP_EOL;
    }

    private static function formatCli(mixed $value, int $depth = 0): string
    {
        $indent = str_repeat('  ', $depth);

        if (is_null($value)) {
            return 'Null';
        }

        if (is_bool($value)) {
            return $value ? 'True' : 'False';
        }

        if (is_string($value) || is_int($value) || is_float($value)) {
            return (string) $value;
        }

        if ($value instanceof Closure) {
            return 'Closure';
        }

        if ($value instanceof UnitEnum) {
            return $value::class . '::' . $value->name;
        }

        if (is_array($value)) {
            if ($value === []) {
                return '[]';
            }

            $lines = ['['];
            foreach ($value as $key => $item) {
                $lines[] = $indent . '  ' . $key . ': ' . self::formatCli($item, $depth + 1);
            }
            $lines[] = $indent . ']';

            return implode(PHP_EOL, $lines);
        }

        if (is_object($value)) {
            $id = spl_object_id($value);
            if (isset(self::$visitedObjects[$id])) {
                return '*RECURSION (' . $value::class . ')*';
            }

            self::$visitedObjects[$id] = true;

            $lines = [$value::class . ' {'];
            foreach (new ReflectionObject($value)->getProperties() as $property) {
                $name = $property->getName();
                $rendered = $property->isInitialized($value)
                    ? self::formatCli($property->getValue($value), $depth + 1)
                    : 'uninitialized';
                $lines[] = $indent . '  ' . $name . ': ' . $rendered;
            }
            $lines[] = $indent . '}';

            return implode(PHP_EOL, $lines);
        }

        return get_debug_type($value);
    }

    /** @var array<string, string> */
    private const array STYLES = [
        'label' => 'color:#FFD700;',
        'key' => 'color:#A52A2A;',
        'value' => 'color:#D2B48C; display: inline-block; padding-left: 2px;',
        'title' => 'color:#0F0F0F; margin:0; line-height:1.5; display:block;',
        'content' => 'color:purple;',
        'partition' => 'border-left: 1px dotted #FFD700; margin: 5px 8px; padding: 2px 6px; line-height:1.36',
        'container' => 'border: 1px dashed tan; padding: 5px 10px; margin-bottom:6px;',
    ];

    private static function style(string $flag): string
    {
        return self::STYLES[$flag] ?? '';
    }

    private static function closure(Closure $closure): string
    {
        return new ReflectionFunction($closure)->getName();
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
