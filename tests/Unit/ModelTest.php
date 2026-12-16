<?php

declare(strict_types=1);

use Groy\Support\Carbon;
use Groy\Support\Database\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $puid
 * @property string $bind
 * @property string|null $guid
 * @property string|null $suid
 * @property string|null $tuid
 * @property string|null $author
 * @property string $name
 */
#[Unguarded]
#[Table(name: 'test_models')]
class TestModel extends Model
{
    use HasFactory;
}

beforeEach(function (): void {
    /** @var Builder $schema */
    $schema = Schema::connection('testing');

    $schema->dropIfExists('test_models');
    $schema->create('test_models', function (Blueprint $table): void {
        $table->id();
        $table->string('puid')->unique();
        $table->string('bind')->unique();
        $table->string('guid')->nullable();
        $table->string('suid')->nullable();
        $table->string('tuid')->nullable();
        $table->string('author')->nullable();
        $table->string('name');
        $table->timestamp('created')->nullable();
        $table->timestamp('updated')->nullable();
        $table->timestamp('deleted')->nullable();
    });
});

it('uses custom timestamp column names', function (): void {
    expect(TestModel::CREATED_AT)->toBe('created')
        ->and(TestModel::UPDATED_AT)->toBe('updated')
        ->and(TestModel::DELETED_AT)->toBe('deleted');
});

it('casts timestamps to Groy Carbon instances', function (): void {
    $model = TestModel::query()->create(['name' => 'CarbonTest']);
    $model->delete();

    expect($model->created)->toBeInstanceOf(Carbon::class)
        ->and($model->updated)->toBeInstanceOf(Carbon::class)
        ->and($model->deleted)->toBeInstanceOf(Carbon::class);
});

it('uses puid as route key name', function (): void {
    $model = new TestModel;

    expect($model->getRouteKeyName())->toBe('puid');
});

it('auto-generates puid and bind on creating', function (): void {
    $model = TestModel::query()->create(['name' => 'Alpha']);

    expect($model->puid)->toBeString()
        ->and(Str::isUlid($model->puid))->toBeTrue()
        ->and($model->bind)->toBeString()
        ->and(Str::isUuid($model->bind))->toBeTrue();
});

it('preserves provided puid and bind on creating', function (): void {
    $puid = (string) Str::ulid();
    $bind = (string) Str::uuid();

    $model = TestModel::query()->create([
        'puid' => $puid,
        'bind' => $bind,
        'name' => 'Beta',
    ]);

    expect($model->puid)->toBe($puid)
        ->and($model->bind)->toBe($bind);
});

it('checks column existence and attribute values', function (): void {
    $model = TestModel::query()->create(['name' => 'Gamma']);

    expect($model->hasColumn('name'))->toBeTrue()
        ->and($model->hasColumn('non_existent'))->toBeFalse()
        ->and($model->hasValue('name'))->toBeTrue()
        ->and($model->hasValue('name', 'Gamma'))->toBeTrue()
        ->and($model->hasValue('name', 'Other'))->toBeFalse()
        ->and($model->hasValue('guid'))->toBeFalse();
});

it('retrieves lastRow, lastID, and lastSN', function (): void {
    $first = TestModel::query()->create(['name' => 'First', 'guid' => 'G-1', 'created' => now()->subMinute()]);
    $second = TestModel::query()->create(['name' => 'Second', 'guid' => 'G-2', 'created' => now()]);

    $probe = new TestModel;

    expect($probe->lastRow(false)?->id)->toBe($second->id)
        ->and($probe->lastID('id', false))->toBe($second->id)
        ->and($probe->lastSN('guid', false))->toBe('G-2')
        ->and($first->id)->not->toBe($second->id);
});

it('finds records via findBy and identifier helpers', function (): void {
    $model = TestModel::query()->create([
        'name' => 'Delta',
        'guid' => 'guid-1',
        'suid' => 'suid-1',
        'tuid' => 'tuid-1',
        'author' => 'author-1',
    ]);

    expect(TestModel::findBy('name', 'Delta')?->id)->toBe($model->id)
        ->and(TestModel::findBy('name', 'Delta', 'name'))->toBe('Delta')
        ->and(TestModel::findBy('name', 'Delta', ['id', 'name'])?->name)->toBe('Delta')
        ->and(TestModel::findGuid('guid-1')?->id)->toBe($model->id)
        ->and(TestModel::findPuid($model->puid)?->id)->toBe($model->id)
        ->and(TestModel::findSuid('suid-1')?->id)->toBe($model->id)
        ->and(TestModel::findTuid('tuid-1')?->id)->toBe($model->id)
        ->and(TestModel::findAuthor('author-1')?->id)->toBe($model->id);
});

it('returns model on safeCreate success and false on QueryException', function (): void {
    $created = TestModel::safeCreate(['name' => 'Epsilon']);
    expect($created)->toBeInstanceOf(TestModel::class);

    // Missing required 'name' column triggers QueryException
    $failed = TestModel::safeCreate([]);
    expect($failed)->toBeFalse();
});

it('supports soft deletes using the deleted column', function (): void {
    $first = TestModel::query()->create(['name' => 'Active', 'created' => now()->subMinute()]);
    $second = TestModel::query()->create(['name' => 'Trashed', 'created' => now()]);

    $second->delete();

    $probe = new TestModel;

    expect($second->trashed())->toBeTrue()
        ->and(TestModel::query()->count())->toBe(1)
        ->and(TestModel::withTrashed()->count())->toBe(2)
        ->and($probe->lastRow(false)?->id)->toBe($first->id)
        ->and($probe->lastRow(true)?->id)->toBe($second->id);
});
