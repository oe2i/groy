<?php

declare(strict_types=1);

namespace Groy\Support\Database;

use Groy\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * @property string $puid
 * @property string $bind
 */
abstract class Model extends EloquentModel
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    use SoftDeletes;

    /** Custom timestamp column names — project convention. */
    public const string CREATED_AT = 'created';

    public const string UPDATED_AT = 'updated';

    public const string DELETED_AT = 'deleted';

    /**
     * Bootstrap the model and its traits.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model): void {
            if (empty($model->puid)) {
                $model->puid = (string) Str::ulid();
            }

            if (empty($model->bind)) {
                $model->bind = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the route key for the model.
     * Routes resolve via puid — the public ULID identifier, never the internal id.
     */
    public function getRouteKeyName(): string
    {
        return 'puid';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created' => 'datetime',
            'updated' => 'datetime',
            'deleted' => 'datetime',
        ];
    }

    /**
     * Return a timestamp as a Groy Carbon object.
     */
    // @phpstan-ignore method.childReturnType
    protected function asDateTime(mixed $value): Carbon
    {
        return Carbon::instance(parent::asDateTime($value));
    }

    /**
     * Determine if the model's table has a given column.
     */
    public function hasColumn(string $column): bool
    {
        return Schema::hasColumn($this->getTable(), $column);
    }

    /**
     * Determine if a column is set on the model, optionally matching a value.
     */
    public function hasValue(string $column, mixed $value = null): bool
    {
        if (is_null($value)) {
            return isset($this->{$column});
        }

        return isset($this->{$column}) && $this->{$column} == $value;
    }

    /**
     * Retrieve the latest record, optionally including soft-deleted records.
     */
    public function lastRow(bool $withTrashed = true): ?static
    {
        /** @var Builder<static> $query */
        $query = $withTrashed ? static::withTrashed() : static::query();

        return $query->latest()->first();
    }

    /**
     * Retrieve the ID of the latest record.
     */
    public function lastID(string $id = 'id', bool $withTrashed = true): mixed
    {
        $record = $this->lastRow($withTrashed);

        return $record?->{$id};
    }

    /**
     * Retrieve a serial/identifier column value from the latest record.
     */
    public function lastSN(string $column = 'guid', bool $withTrashed = true): mixed
    {
        $record = $this->lastRow($withTrashed);

        return $record?->{$column};
    }

    /**
     * Find a record (or specific column(s)) by a given field and value.
     *
     * @param  array<int, string>|string|null  $column
     */
    public static function findBy(string $field, mixed $value, array|string|null $column = null): mixed
    {
        if (is_array($column)) {
            return static::query()->select($column)->where($field, $value)->first();
        }

        $record = static::query()->where($field, $value)->first();

        if ($record !== null && is_string($column) && isset($record->{$column})) {
            return $record->{$column};
        }

        return $record;
    }

    /**
     * Find a record by its guid.
     *
     * @param  array<int, string>|string|null  $column
     */
    public static function findGuid(mixed $value, array|string|null $column = null, string $field = 'guid'): mixed
    {
        return static::findBy($field, $value, $column);
    }

    /**
     * Find a record by its puid.
     *
     * @param  array<int, string>|string|null  $column
     */
    public static function findPuid(mixed $value, array|string|null $column = null, string $field = 'puid'): mixed
    {
        return static::findBy($field, $value, $column);
    }

    /**
     * Find a record by its suid.
     *
     * @param  array<int, string>|string|null  $column
     */
    public static function findSuid(mixed $value, array|string|null $column = null, string $field = 'suid'): mixed
    {
        return static::findBy($field, $value, $column);
    }

    /**
     * Find a record by its tuid.
     *
     * @param  array<int, string>|string|null  $column
     */
    public static function findTuid(mixed $value, array|string|null $column = null, string $field = 'tuid'): mixed
    {
        return static::findBy($field, $value, $column);
    }

    /**
     * Find a record by its author.
     *
     * @param  array<int, string>|string|null  $column
     */
    public static function findAuthor(mixed $value, array|string|null $column = null, string $field = 'author'): mixed
    {
        return static::findBy($field, $value, $column);
    }

    /**
     * Create a new model instance, logging and returning false on QueryException.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function safeCreate(array $attributes): static|false
    {
        try {
            return static::query()->create($attributes);
        } catch (QueryException $queryException) {
            Log::error('Error::DB->Create: ' . $queryException->getMessage());

            return false;
        }
    }
}
