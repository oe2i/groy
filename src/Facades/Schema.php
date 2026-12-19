<?php

declare(strict_types=1);

namespace Groy\Facades;

use Groy\Database\Schema\Driver;
use Groy\Database\Schema\MariaDb;
use Groy\Database\Schema\MongoDb;
use Groy\Database\Schema\MySql;
use Groy\Database\Schema\PgSql;
use Groy\Database\Schema\Sqlite;
use Groy\Database\Schema\SqlServer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\ColumnDefinition;

use function is_string;

class Schema
{
    protected static ?string $driver = null;

    protected static ?Driver $driverInstance = null;

    /**
     * @var array<string, class-string<Driver>>
     */
    protected static array $drivers = [
        'sqlite' => Sqlite::class,
        'mysql' => MySql::class,
        'mariadb' => MariaDb::class,
        'pgsql' => PgSql::class,
        'mongodb' => MongoDb::class,
        'sqlsrv' => SqlServer::class,
    ];

    /**
     * Set the database driver, resolving from the environment when omitted.
     */
    public static function setDriver(?string $driver = null): string
    {
        static::$driverInstance = null;

        if ($driver !== null && trim($driver) !== '') {
            return static::$driver = strtolower(trim($driver));
        }

        $default = config('database.default', 'mysql');
        $connection = is_string($default) && trim($default) !== '' ? strtolower(trim($default)) : 'mysql';
        $configuredDriver = config("database.connections.{$connection}.driver");

        if (is_string($configuredDriver) && trim($configuredDriver) !== '') {
            return static::$driver = strtolower(trim($configuredDriver));
        }

        return static::$driver = $connection;
    }

    /**
     * Get the active database driver.
     */
    public static function getDriver(): string
    {
        return static::$driver ?? static::setDriver();
    }

    /**
     * Determine if the active driver matches any of the given drivers.
     */
    public static function isDriver(string ...$drivers): bool
    {
        $current = static::getDriver();

        return array_any($drivers, fn (string $driver): bool => strtolower(trim($driver)) === $current);
    }

    /**
     * Reset the cached database driver.
     */
    public static function resetDriver(): void
    {
        static::$driver = null;
        static::$driverInstance = null;
    }

    /**
     * Resolve the active schema driver instance.
     */
    public static function driver(): Driver
    {
        if (static::$driverInstance instanceof Driver) {
            return static::$driverInstance;
        }

        $driverClass = static::$drivers[static::getDriver()] ?? Driver::class;

        return static::$driverInstance = new $driverClass;
    }

    /**
     * Add a nullable, unique GUID string column to the table.
     */
    public static function guid(Blueprint $table, string $field = 'guid', int $length = 10): void
    {
        static::driver()->guid($table, $field, $length);
    }

    /**
     * Add a nullable, unique string column to the table.
     */
    public static function unique(Blueprint $table, string $field, int $length = 30): void
    {
        static::driver()->unique($table, $field, $length);
    }

    /**
     * Add a nullable bigInteger money column with a default value.
     */
    public static function money(Blueprint $table, string $field = 'money', int $default = 0): void
    {
        static::driver()->money($table, $field, $default);
    }

    /**
     * Add a nullable bigInteger number column with a default value.
     */
    public static function number(Blueprint $table, string $field = 'number', int $default = 0): void
    {
        static::driver()->number($table, $field, $default);
    }

    /**
     * Add a nullable decimal amount column with a default value.
     */
    public static function amount(Blueprint $table, string $field = 'amount', int $length = 15, int $decimals = 2, float $default = 0.0): void
    {
        static::driver()->amount($table, $field, $length, $decimals, $default);
    }

    /**
     * Add a nullable decimal percentage column with a default value.
     */
    public static function percentage(Blueprint $table, string $field = 'percentage', int $length = 6, int $decimals = 4, float $default = 0.0): void
    {
        static::driver()->percentage($table, $field, $length, $decimals, $default);
    }

    /**
     * Add a nullable decimal price column with a default value.
     */
    public static function price(Blueprint $table, string $field = 'price', int $length = 10, int $decimals = 2, float $default = 0.0): void
    {
        static::driver()->price($table, $field, $length, $decimals, $default);
    }

    /**
     * Add a nullable string address column.
     */
    public static function address(Blueprint $table, string $field = 'address', int $length = 120): void
    {
        static::driver()->address($table, $field, $length);
    }

    /**
     * Add a nullable string textfield column.
     */
    public static function textfield(Blueprint $table, string $field, int $length = 40): void
    {
        static::driver()->textfield($table, $field, $length);
    }

    /**
     * Add a nullable string textarea column.
     */
    public static function textarea(Blueprint $table, string $field, int $length = 200): void
    {
        static::driver()->textarea($table, $field, $length);
    }

    /**
     * Add a nullable string tinytext column.
     */
    public static function tinytext(Blueprint $table, string $field, int $length = 12): void
    {
        static::driver()->tinytext($table, $field, $length);
    }

    /**
     * Add a nullable created timestamp column defaulting to current timestamp.
     */
    public static function created(Blueprint $table, ?int $precision = null, string $column = 'created'): void
    {
        static::driver()->created($table, $precision, $column);
    }

    /**
     * Add a nullable updated timestamp column defaulting to current timestamp.
     */
    public static function updated(Blueprint $table, ?int $precision = null, string $column = 'updated'): void
    {
        static::driver()->updated($table, $precision, $column);
    }

    /**
     * Add a nullable deleted timestamp column.
     */
    public static function deleted(Blueprint $table, ?int $precision = null, string $column = 'deleted'): void
    {
        static::driver()->deleted($table, $precision, $column);
    }

    /**
     * Add created, updated, and deleted timestamp columns.
     */
    public static function timestamps(Blueprint $table, ?int $precision = null): void
    {
        static::driver()->timestamps($table, $precision);
    }

    /**
     * Add a string name column with optional index and nullability.
     */
    public static function name(Blueprint $table, string $field = 'name', int $length = 60, bool $index = true, bool $nullable = true): void
    {
        static::driver()->name($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string description column with optional index and nullability.
     */
    public static function description(Blueprint $table, string $field = 'description', int $length = 500, bool $index = false, bool $nullable = true): void
    {
        static::driver()->description($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string summary column with optional index and nullability.
     */
    public static function summary(Blueprint $table, string $field = 'summary', int $length = 100, bool $index = false, bool $nullable = true): void
    {
        static::driver()->summary($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string note column with optional index and nullability.
     */
    public static function note(Blueprint $table, string $field = 'note', int $length = 200, bool $index = false, bool $nullable = true): void
    {
        static::driver()->note($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string type column with optional index, nullability, and uniqueness.
     */
    public static function type(Blueprint $table, string $field = 'type', int $length = 18, bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string product column with optional index, nullability, and uniqueness.
     */
    public static function product(Blueprint $table, string $field = 'product', int $length = 40, bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->product($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string phone column with optional index, nullability, and uniqueness.
     */
    public static function phone(Blueprint $table, string $field = 'phone', int $length = 20, bool $index = true, bool $nullable = true, bool $unique = true): void
    {
        static::driver()->phone($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string email column with optional index, nullability, and uniqueness.
     */
    public static function email(Blueprint $table, string $field = 'email', int $length = 50, bool $index = true, bool $nullable = true, bool $unique = true): void
    {
        static::driver()->email($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string website column with optional index, nullability, and uniqueness.
     */
    public static function website(Blueprint $table, string $field = 'website', int $length = 50, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->website($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string subject column with optional index, nullability, and uniqueness.
     */
    public static function subject(Blueprint $table, string $field = 'subject', int $length = 70, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->subject($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string brand column with optional index and nullability.
     */
    public static function brand(Blueprint $table, string $field = 'brand', int $length = 20, bool $index = true, bool $nullable = true): void
    {
        static::driver()->brand($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string grid column with optional index, nullability, and uniqueness.
     */
    public static function grid(Blueprint $table, string $field = 'grid', int $length = 10, bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->grid($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string code column with optional index, nullability, and uniqueness.
     */
    public static function code(Blueprint $table, string $field = 'code', int $length = 20, bool $index = true, bool $nullable = true, bool $unique = true): void
    {
        static::driver()->code($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string status column with optional index and nullability.
     */
    public static function status(Blueprint $table, string $field = 'status', int $length = 14, bool $index = true, bool $nullable = true): void
    {
        static::driver()->status($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string gender column with optional index and nullability.
     */
    public static function gender(Blueprint $table, string $field = 'gender', int $length = 6, bool $index = true, bool $nullable = true): void
    {
        static::driver()->gender($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a date birthdate column with optional index and nullability.
     */
    public static function birthdate(Blueprint $table, string $field = 'birthdate', bool $index = true, bool $nullable = true): void
    {
        static::driver()->birthdate($table, $field, $index, $nullable);
    }

    /**
     * Add a boolean column with default, optional index, and nullability.
     */
    public static function boolean(Blueprint $table, string $field, bool $default = false, bool $index = false, bool $nullable = true): void
    {
        static::driver()->boolean($table, $field, $default, $index, $nullable);
    }

    /**
     * Add a tiny string column with optional index, nullability, and uniqueness.
     */
    public static function tiny(Blueprint $table, string $field, int $length = 8, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->tiny($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a small string column with optional index, nullability, and uniqueness.
     */
    public static function small(Blueprint $table, string $field, int $length = 16, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->small($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a medium string column with optional index, nullability, and uniqueness.
     */
    public static function medium(Blueprint $table, string $field, int $length = 32, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->medium($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a filename string column with optional index, nullability, and uniqueness.
     */
    public static function filename(Blueprint $table, string $field, int $length = 100, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->filename($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add an enum column with optional index, nullability, and uniqueness.
     *
     * @param  array<int, string>  $allowed
     */
    public static function ofEnum(Blueprint $table, string $field, array $allowed, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->ofEnum($table, $field, $allowed, $index, $nullable, $unique);
    }

    /**
     * Add a time column with optional index, nullability, and uniqueness.
     */
    public static function ofTime(Blueprint $table, string $field = 'time', bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->ofTime($table, $field, $index, $nullable, $unique);
    }

    /**
     * Add a date column with optional index, nullability, and uniqueness.
     */
    public static function ofDate(Blueprint $table, string $field = 'date', bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->ofDate($table, $field, $index, $nullable, $unique);
    }

    /**
     * Add a day-of-week enum column with optional index, nullability, and uniqueness.
     */
    public static function ofDay(Blueprint $table, string $field = 'day', bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->ofDay($table, $field, $index, $nullable, $unique);
    }

    /**
     * Add a json column with optional nullability.
     */
    public static function ofJson(Blueprint $table, string $field, bool $nullable = true): void
    {
        static::driver()->ofJson($table, $field, $nullable);
    }

    /**
     * Add a virtual column extracted from a JSON key.
     */
    public static function ofJsonKey(Blueprint $table, string $field, string $key, int $length = 32, bool $index = false, bool $unique = false, ?string $alias = null): ColumnDefinition
    {
        return static::driver()->ofJsonKey($table, $field, $key, $length, $index, $unique, $alias);
    }

    /**
     * Add an indexed virtual column extracted from a JSON key.
     */
    public static function ofJsonKeyIndex(Blueprint $table, string $field, string $key, int $length = 32, ?string $alias = null): ColumnDefinition
    {
        return static::driver()->ofJsonKeyIndex($table, $field, $key, $length, $alias);
    }

    /**
     * Add a unique virtual column extracted from a JSON key.
     */
    public static function ofJsonKeyUnique(Blueprint $table, string $field, string $key, int $length = 32, ?string $alias = null): ColumnDefinition
    {
        return static::driver()->ofJsonKeyUnique($table, $field, $key, $length, $alias);
    }

    /**
     * Add a period column as date, time, or day-of-week enum.
     */
    public static function period(Blueprint $table, string $field = 'period', string $type = 'date', bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        static::driver()->period($table, $field, $type, $index, $nullable, $unique);
    }

    /**
     * Add a nullable char column sized for binding to another column.
     */
    public static function bindTo(Blueprint $table, string $field, string $bindColumn = 'puid', int $length = 36): void
    {
        static::driver()->bindTo($table, $field, $bindColumn, $length);
    }

    /**
     * Add a foreign key char column referencing another table.
     */
    public static function foreign(Blueprint $table, string $foreign, string $bind = 'bind', int $length = 36, string $after = ''): void
    {
        static::driver()->foreign($table, $foreign, $bind, $length, $after);
    }

    /**
     * Add a self-referencing foreign key char column.
     */
    public static function foreignSelf(Blueprint $table, string $foreign, string $bind = 'bind', int $length = 36): void
    {
        static::driver()->foreignSelf($table, $foreign, $bind, $length);
    }

    /**
     * Add digital, physical, or all contact columns.
     */
    public static function contacts(Blueprint $table, string $type = 'all'): void
    {
        static::driver()->contacts($table, $type);
    }

    /**
     * Add digital contact columns.
     */
    public static function digitalContacts(Blueprint $table): void
    {
        static::driver()->digitalContacts($table);
    }

    /**
     * Add physical contact columns.
     */
    public static function physicalContacts(Blueprint $table): void
    {
        static::driver()->physicalContacts($table);
    }

    /**
     * Add auto-incrementing id, puid, and bind columns to the table.
     */
    public static function ids(Blueprint $table, int $length = 36): void
    {
        static::driver()->ids($table, $length);
    }
}
