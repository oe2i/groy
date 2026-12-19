<?php

declare(strict_types=1);

namespace Groy\Database\Schema;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\ColumnDefinition;
use Illuminate\Support\Str;

class Driver
{
    /**
     * Add a nullable, unique GUID string column to the table.
     */
    public function guid(Blueprint $table, string $field = 'guid', int $length = 10): void
    {
        $this->unique($table, $field, $length);
    }

    /**
     * Add a nullable, unique string column to the table.
     */
    public function unique(Blueprint $table, string $field, int $length = 30): void
    {
        $table->string($field, $length)->nullable()->unique();
    }

    /**
     * Add a nullable bigInteger money column with a default value.
     */
    public function money(Blueprint $table, string $field = 'money', int $default = 0): void
    {
        $this->number($table, $field, $default);
    }

    /**
     * Add a nullable bigInteger number column with a default value.
     */
    public function number(Blueprint $table, string $field = 'number', int $default = 0): void
    {
        $table->bigInteger($field)->nullable()->default($default);
    }

    /**
     * Add a nullable decimal amount column with a default value.
     */
    public function amount(Blueprint $table, string $field = 'amount', int $length = 15, int $decimals = 2, float $default = 0.0): void
    {
        $table->decimal($field, $length, $decimals)->nullable()->default($default);
    }

    /**
     * Add a nullable decimal percentage column with a default value.
     */
    public function percentage(Blueprint $table, string $field = 'percentage', int $length = 6, int $decimals = 4, float $default = 0.0): void
    {
        $this->amount($table, $field, $length, $decimals, $default);
    }

    /**
     * Add a nullable decimal price column with a default value.
     */
    public function price(Blueprint $table, string $field = 'price', int $length = 10, int $decimals = 2, float $default = 0.0): void
    {
        $this->amount($table, $field, $length, $decimals, $default);
    }

    /**
     * Add a nullable string address column.
     */
    public function address(Blueprint $table, string $field = 'address', int $length = 120): void
    {
        $this->textfield($table, $field, $length);
    }

    /**
     * Add a nullable string textfield column.
     */
    public function textfield(Blueprint $table, string $field, int $length = 40): void
    {
        $table->string($field, $length)->nullable();
    }

    /**
     * Add a nullable string textarea column.
     */
    public function textarea(Blueprint $table, string $field, int $length = 200): void
    {
        $this->textfield($table, $field, $length);
    }

    /**
     * Add a nullable string tinytext column.
     */
    public function tinytext(Blueprint $table, string $field, int $length = 12): void
    {
        $this->textfield($table, $field, $length);
    }

    /**
     * Add a nullable created timestamp column defaulting to current timestamp.
     */
    public function created(Blueprint $table, ?int $precision = null, string $column = 'created'): void
    {
        $table->timestamp($column, $precision)->useCurrent()->nullable();
    }

    /**
     * Add a nullable updated timestamp column defaulting to current timestamp.
     */
    public function updated(Blueprint $table, ?int $precision = null, string $column = 'updated'): void
    {
        $this->created($table, $precision, $column);
    }

    /**
     * Add a nullable deleted timestamp column.
     */
    public function deleted(Blueprint $table, ?int $precision = null, string $column = 'deleted'): void
    {
        $table->timestamp($column, $precision)->nullable();
    }

    /**
     * Add created, updated, and deleted timestamp columns.
     */
    public function timestamps(Blueprint $table, ?int $precision = null): void
    {
        $this->created($table, $precision);
        $this->updated($table, $precision);
        $this->deleted($table, $precision);
    }

    /**
     * Add a string name column with optional index and nullability.
     */
    public function name(Blueprint $table, string $field = 'name', int $length = 60, bool $index = true, bool $nullable = true): void
    {
        $this->prepare($table->string($field, $length), $index, $nullable, false);
    }

    /**
     * Add a string description column with optional index and nullability.
     */
    public function description(Blueprint $table, string $field = 'description', int $length = 500, bool $index = false, bool $nullable = true): void
    {
        $this->name($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string summary column with optional index and nullability.
     */
    public function summary(Blueprint $table, string $field = 'summary', int $length = 100, bool $index = false, bool $nullable = true): void
    {
        $this->name($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string note column with optional index and nullability.
     */
    public function note(Blueprint $table, string $field = 'note', int $length = 200, bool $index = false, bool $nullable = true): void
    {
        $this->name($table, $field, $length, $index, $nullable);
    }

    /**
     * Add a string type column with optional index, nullability, and uniqueness.
     */
    public function type(Blueprint $table, string $field = 'type', int $length = 18, bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        $this->prepare($table->string($field, $length), $index, $nullable, $unique);
    }

    /**
     * Add a string product column with optional index, nullability, and uniqueness.
     */
    public function product(Blueprint $table, string $field = 'product', int $length = 40, bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string phone column with optional index, nullability, and uniqueness.
     */
    public function phone(Blueprint $table, string $field = 'phone', int $length = 20, bool $index = true, bool $nullable = true, bool $unique = true): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string email column with optional index, nullability, and uniqueness.
     */
    public function email(Blueprint $table, string $field = 'email', int $length = 50, bool $index = true, bool $nullable = true, bool $unique = true): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string website column with optional index, nullability, and uniqueness.
     */
    public function website(Blueprint $table, string $field = 'website', int $length = 50, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string subject column with optional index, nullability, and uniqueness.
     */
    public function subject(Blueprint $table, string $field = 'subject', int $length = 70, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string brand column with optional index and nullability.
     */
    public function brand(Blueprint $table, string $field = 'brand', int $length = 20, bool $index = true, bool $nullable = true): void
    {
        $this->type($table, $field, $length, $index, $nullable, false);
    }

    /**
     * Add a string grid column with optional index, nullability, and uniqueness.
     */
    public function grid(Blueprint $table, string $field = 'grid', int $length = 10, bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string code column with optional index, nullability, and uniqueness.
     */
    public function code(Blueprint $table, string $field = 'code', int $length = 20, bool $index = true, bool $nullable = true, bool $unique = true): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a string status column with optional index and nullability.
     */
    public function status(Blueprint $table, string $field = 'status', int $length = 14, bool $index = true, bool $nullable = true): void
    {
        $this->type($table, $field, $length, $index, $nullable, false);
    }

    /**
     * Add a string gender column with optional index and nullability.
     */
    public function gender(Blueprint $table, string $field = 'gender', int $length = 6, bool $index = true, bool $nullable = true): void
    {
        $this->type($table, $field, $length, $index, $nullable, false);
    }

    /**
     * Add a date birthdate column with optional index and nullability.
     */
    public function birthdate(Blueprint $table, string $field = 'birthdate', bool $index = true, bool $nullable = true): void
    {
        $this->prepare($table->date($field), $index, $nullable, false);
    }

    /**
     * Add a boolean column with default, optional index, and nullability.
     */
    public function boolean(Blueprint $table, string $field, bool $default = false, bool $index = false, bool $nullable = true): void
    {
        $this->prepare($table->boolean($field)->default($default), $index, $nullable, false);
    }

    /**
     * Add a tiny string column with optional index, nullability, and uniqueness.
     */
    public function tiny(Blueprint $table, string $field, int $length = 8, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a small string column with optional index, nullability, and uniqueness.
     */
    public function small(Blueprint $table, string $field, int $length = 16, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a medium string column with optional index, nullability, and uniqueness.
     */
    public function medium(Blueprint $table, string $field, int $length = 32, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add a filename string column with optional index, nullability, and uniqueness.
     */
    public function filename(Blueprint $table, string $field, int $length = 100, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        $this->type($table, $field, $length, $index, $nullable, $unique);
    }

    /**
     * Add an enum column with optional index, nullability, and uniqueness.
     *
     * @param  array<int, string>  $allowed
     */
    public function ofEnum(Blueprint $table, string $field, array $allowed, bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        $this->prepare($table->enum($field, $allowed), $index, $nullable, $unique);
    }

    /**
     * Add a time column with optional index, nullability, and uniqueness.
     */
    public function ofTime(Blueprint $table, string $field = 'time', bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        $this->prepare($table->time($field), $index, $nullable, $unique);
    }

    /**
     * Add a date column with optional index, nullability, and uniqueness.
     */
    public function ofDate(Blueprint $table, string $field = 'date', bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        $this->prepare($table->date($field), $index, $nullable, $unique);
    }

    /**
     * Add a day-of-week enum column with optional index, nullability, and uniqueness.
     */
    public function ofDay(Blueprint $table, string $field = 'day', bool $index = false, bool $nullable = true, bool $unique = false): void
    {
        $this->ofEnum($table, $field, ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'], $index, $nullable, $unique);
    }

    /**
     * Add a json column with optional nullability.
     */
    public function ofJson(Blueprint $table, string $field, bool $nullable = true): void
    {
        $this->prepare($table->json($field), false, $nullable, false);
    }

    /**
     * Add a virtual column extracted from a JSON key.
     */
    public function ofJsonKey(Blueprint $table, string $field, string $key, int $length = 32, bool $index = false, bool $unique = false, ?string $alias = null): ColumnDefinition
    {
        $alias ??= "{$field}_{$key}";

        $column = $table->string($alias, $length)
            ->virtualAs($this->jsonKeyExpression($field, $key));

        return $this->prepare($column, $index, true, $unique);
    }

    /**
     * Add an indexed virtual column extracted from a JSON key.
     */
    public function ofJsonKeyIndex(Blueprint $table, string $field, string $key, int $length = 32, ?string $alias = null): ColumnDefinition
    {
        return $this->ofJsonKey($table, $field, $key, $length, index: true, alias: $alias);
    }

    /**
     * Add a unique virtual column extracted from a JSON key.
     */
    public function ofJsonKeyUnique(Blueprint $table, string $field, string $key, int $length = 32, ?string $alias = null): ColumnDefinition
    {
        return $this->ofJsonKey($table, $field, $key, $length, unique: true, alias: $alias);
    }

    /**
     * Add a period column as date, time, or day-of-week enum.
     */
    public function period(Blueprint $table, string $field = 'period', string $type = 'date', bool $index = true, bool $nullable = true, bool $unique = false): void
    {
        match ($type) {
            'day' => $this->ofDay($table, $field, $index, $nullable, $unique),
            'time' => $this->ofTime($table, $field, $index, $nullable, $unique),
            default => $this->ofDate($table, $field, $index, $nullable, $unique),
        };
    }

    /**
     * Add a nullable char column sized for binding to another column.
     */
    public function bindTo(Blueprint $table, string $field, string $bindColumn = 'puid', int $length = 36): void
    {
        $columnLength = $bindColumn === 'puid' && $length >= 36 ? $length - 10 : $length;

        $table->char($field, $columnLength)->nullable();
    }

    /**
     * Add a foreign key char column referencing another table.
     */
    public function foreign(Blueprint $table, string $foreign, string $bind = 'bind', int $length = 36, string $after = ''): void
    {
        $field = "{$foreign}_{$bind}";

        $reference = match (true) {
            str_starts_with($foreign, 'related_') => Str::after($foreign, 'related_'),
            str_ends_with($foreign, '_related') => Str::before($foreign, '_related'),
            default => $foreign,
        };

        $column = $table->char($field, $length)->nullable()->index();

        if ($after !== '') {
            $column->after($after);
        }

        $table->foreign($field)->references($bind)->on(Str::plural($reference))->cascadeOnUpdate()->restrictOnDelete();
    }

    /**
     * Add a self-referencing foreign key char column.
     */
    public function foreignSelf(Blueprint $table, string $foreign, string $bind = 'bind', int $length = 36): void
    {
        $field = Str::singular($foreign) . '_' . $bind;

        $table->char($field, $length)->nullable()->index();
        $table->foreign($field)->references($bind)->on($table->getTable())->onUpdate('cascade')->onDelete('restrict');
    }

    /**
     * Add digital, physical, or all contact columns.
     */
    public function contacts(Blueprint $table, string $type = 'all'): void
    {
        if ($type === 'digital' || $type === 'all') {
            $this->email($table);
            $this->phone($table);
        }

        if ($type === 'physical' || $type === 'all') {
            $this->address($table);
            $this->textfield($table, 'suburb');
            $this->textfield($table, 'town');
            $this->textfield($table, 'city');
            $this->textfield($table, 'state');
            $this->textfield($table, 'postcode');
            $this->subject($table, 'country');
        }
    }

    /**
     * Add digital contact columns.
     */
    public function digitalContacts(Blueprint $table): void
    {
        $this->contacts($table, 'digital');
    }

    /**
     * Add physical contact columns.
     */
    public function physicalContacts(Blueprint $table): void
    {
        $this->contacts($table, 'physical');
    }

    /**
     * Build the SQL expression for extracting a JSON key as text.
     */
    protected function jsonKeyExpression(string $field, string $key): string
    {
        return "JSON_UNQUOTE(JSON_EXTRACT(`{$field}`, '$.{$key}'))";
    }

    /**
     * Apply common column modifiers (nullable, index, unique).
     */
    protected function prepare(ColumnDefinition $column, bool $index = false, bool $nullable = true, bool $unique = false): ColumnDefinition
    {
        if ($nullable) {
            $column->nullable();
        }

        if ($index) {
            $column->index();
        }

        if ($unique) {
            $column->unique();
        }

        return $column;
    }

    /**
     * Add auto-incrementing id, puid, and bind columns to the table.
     */
    public function ids(Blueprint $table, int $length = 36): void
    {
        $ulength = $length >= 36 ? $length - 10 : $length;

        $table->bigIncrements('id');
        $table->char('puid', $ulength)->unique()->nullable();
        $table->char('bind', $length)->unique()->nullable();
    }
}
