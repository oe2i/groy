<?php

declare(strict_types=1);

use Groy\Database\Schema\Driver;
use Groy\Database\Schema\MariaDb;
use Groy\Database\Schema\MongoDb;
use Groy\Database\Schema\MySql;
use Groy\Database\Schema\PgSql;
use Groy\Database\Schema\Sqlite;
use Groy\Database\Schema\SqlServer;
use Groy\Facades\Schema;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Database\Schema\Blueprint;

beforeEach(function (): void {
    Schema::resetDriver();
});

it('sets and gets an explicit database driver', function (): void {
    $driver = Schema::setDriver('  PgSQL ');

    expect($driver)->toBe('pgsql')
        ->and(Schema::getDriver())->toBe('pgsql');
});

it('resolves the database driver from config when env is not set', function (): void {
    config()->set('database.default', 'sqlite');
    config()->set('database.connections.sqlite.driver', 'sqlite');

    expect(Schema::getDriver())->toBe('sqlite');
});

it('checks whether the active driver matches given drivers', function (): void {
    Schema::setDriver('mysql');

    expect(Schema::isDriver('mysql'))->toBeTrue()
        ->and(Schema::isDriver('pgsql', 'MySQL'))->toBeTrue()
        ->and(Schema::isDriver('pgsql', 'sqlite'))->toBeFalse();
});

it('resets the cached database driver', function (): void {
    Schema::setDriver('pgsql');
    expect(Schema::getDriver())->toBe('pgsql');

    Schema::resetDriver();
    config()->set('database.default', 'sqlite');

    expect(Schema::getDriver())->toBe('sqlite');
});

it('adds a nullable unique guid column to a blueprint', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'users');

    Schema::guid($blueprint);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(1)
        ->and($columns[0]->get('name'))->toBe('guid')
        ->and($columns[0]->get('type'))->toBe('string')
        ->and($columns[0]->get('length'))->toBe(10)
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[0]->get('unique'))->toBeTrue();
});

it('adds a guid column with custom field name and length', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'users');

    Schema::guid($blueprint, 'public_id', 26);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(1)
        ->and($columns[0]->get('name'))->toBe('public_id')
        ->and($columns[0]->get('length'))->toBe(26)
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[0]->get('unique'))->toBeTrue();
});

it('resolves the matching driver instance for each supported database', function (string $driver, string $expectedClass): void {
    Schema::setDriver($driver);

    expect(Schema::driver())->toBeInstanceOf($expectedClass);
})->with([
    'sqlite' => ['sqlite', Sqlite::class],
    'mysql' => ['mysql', MySql::class],
    'mariadb' => ['mariadb', MariaDb::class],
    'pgsql' => ['pgsql', PgSql::class],
    'mongodb' => ['mongodb', MongoDb::class],
    'sqlsrv' => ['sqlsrv', SqlServer::class],
    'unknown fallback' => ['oci8', Driver::class],
]);

it('adds id, puid, and bind columns to a blueprint with default length', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'users');

    Schema::ids($blueprint);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(3)
        ->and($columns[0]->get('name'))->toBe('id')
        ->and($columns[0]->get('type'))->toBe('bigInteger')
        ->and($columns[0]->get('autoIncrement'))->toBeTrue()
        ->and($columns[1]->get('name'))->toBe('puid')
        ->and($columns[1]->get('type'))->toBe('char')
        ->and($columns[1]->get('length'))->toBe(26)
        ->and($columns[1]->get('nullable'))->toBeTrue()
        ->and($columns[1]->get('unique'))->toBeTrue()
        ->and($columns[2]->get('name'))->toBe('bind')
        ->and($columns[2]->get('type'))->toBe('char')
        ->and($columns[2]->get('length'))->toBe(36)
        ->and($columns[2]->get('nullable'))->toBeTrue()
        ->and($columns[2]->get('unique'))->toBeTrue();
});

it('adds id, puid, and bind columns with custom length below 36', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'users');

    Schema::ids($blueprint, 20);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(3)
        ->and($columns[1]->get('length'))->toBe(20)
        ->and($columns[2]->get('length'))->toBe(20);
});

it('adds a nullable unique string column to a blueprint', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'users');

    Schema::unique($blueprint, 'code', 40);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(1)
        ->and($columns[0]->get('name'))->toBe('code')
        ->and($columns[0]->get('type'))->toBe('string')
        ->and($columns[0]->get('length'))->toBe(40)
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[0]->get('unique'))->toBeTrue();
});

it('adds nullable bigInteger money and number columns with defaults', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'orders');

    Schema::money($blueprint, 'total', 100);
    Schema::number($blueprint, 'quantity', 5);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(2)
        ->and($columns[0]->get('name'))->toBe('total')
        ->and($columns[0]->get('type'))->toBe('bigInteger')
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[0]->get('default'))->toBe(100)
        ->and($columns[1]->get('name'))->toBe('quantity')
        ->and($columns[1]->get('type'))->toBe('bigInteger')
        ->and($columns[1]->get('nullable'))->toBeTrue()
        ->and($columns[1]->get('default'))->toBe(5);
});

it('adds nullable decimal amount, percentage, and price columns with defaults', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'invoices');

    Schema::amount($blueprint);
    Schema::percentage($blueprint, 'tax_rate', 5, 2, 7.5);
    Schema::price($blueprint, 'unit_price', 12, 4, 19.99);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(3)
        ->and($columns[0]->get('name'))->toBe('amount')
        ->and($columns[0]->get('type'))->toBe('decimal')
        ->and($columns[0]->get('total'))->toBe(15)
        ->and($columns[0]->get('places'))->toBe(2)
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[0]->get('default'))->toBe(0.0)
        ->and($columns[1]->get('name'))->toBe('tax_rate')
        ->and($columns[1]->get('total'))->toBe(5)
        ->and($columns[1]->get('places'))->toBe(2)
        ->and($columns[1]->get('default'))->toBe(7.5)
        ->and($columns[2]->get('name'))->toBe('unit_price')
        ->and($columns[2]->get('total'))->toBe(12)
        ->and($columns[2]->get('places'))->toBe(4)
        ->and($columns[2]->get('default'))->toBe(19.99);
});

it('adds nullable string address, textfield, textarea, and tinytext columns', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'profiles');

    Schema::address($blueprint);
    Schema::textfield($blueprint, 'nickname');
    Schema::textarea($blueprint, 'bio');
    Schema::tinytext($blueprint, 'code');

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(4)
        ->and($columns[0]->get('name'))->toBe('address')
        ->and($columns[0]->get('type'))->toBe('string')
        ->and($columns[0]->get('length'))->toBe(120)
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[1]->get('name'))->toBe('nickname')
        ->and($columns[1]->get('length'))->toBe(40)
        ->and($columns[1]->get('nullable'))->toBeTrue()
        ->and($columns[2]->get('name'))->toBe('bio')
        ->and($columns[2]->get('length'))->toBe(200)
        ->and($columns[2]->get('nullable'))->toBeTrue()
        ->and($columns[3]->get('name'))->toBe('code')
        ->and($columns[3]->get('length'))->toBe(12)
        ->and($columns[3]->get('nullable'))->toBeTrue();
});

it('adds created, updated, and deleted timestamp columns', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'posts');

    Schema::timestamps($blueprint, 6);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(3)
        ->and($columns[0]->get('name'))->toBe('created')
        ->and($columns[0]->get('type'))->toBe('timestamp')
        ->and($columns[0]->get('precision'))->toBe(6)
        ->and($columns[0]->get('useCurrent'))->toBeTrue()
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[1]->get('name'))->toBe('updated')
        ->and($columns[1]->get('type'))->toBe('timestamp')
        ->and($columns[1]->get('precision'))->toBe(6)
        ->and($columns[1]->get('useCurrent'))->toBeTrue()
        ->and($columns[1]->get('nullable'))->toBeTrue()
        ->and($columns[2]->get('name'))->toBe('deleted')
        ->and($columns[2]->get('type'))->toBe('timestamp')
        ->and($columns[2]->get('precision'))->toBe(6)
        ->and($columns[2]->get('useCurrent'))->toBeNull()
        ->and($columns[2]->get('nullable'))->toBeTrue();
});

it('adds name, description, summary, and note columns with prepare modifiers', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'articles');

    Schema::name($blueprint);
    Schema::description($blueprint, 'body', 500, true, false);
    Schema::summary($blueprint);
    Schema::note($blueprint);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(4)
        ->and($columns[0]->get('name'))->toBe('name')
        ->and($columns[0]->get('length'))->toBe(60)
        ->and($columns[0]->get('index'))->toBeTrue()
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[1]->get('name'))->toBe('body')
        ->and($columns[1]->get('length'))->toBe(500)
        ->and($columns[1]->get('index'))->toBeTrue()
        ->and($columns[1]->get('nullable'))->toBeNull()
        ->and($columns[2]->get('name'))->toBe('summary')
        ->and($columns[2]->get('length'))->toBe(100)
        ->and($columns[2]->get('index'))->toBeNull()
        ->and($columns[2]->get('nullable'))->toBeTrue()
        ->and($columns[3]->get('name'))->toBe('note')
        ->and($columns[3]->get('length'))->toBe(200)
        ->and($columns[3]->get('index'))->toBeNull()
        ->and($columns[3]->get('nullable'))->toBeTrue();
});

it('adds type, product, phone, email, website, subject, and brand columns', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'contacts');

    Schema::type($blueprint);
    Schema::product($blueprint);
    Schema::phone($blueprint);
    Schema::email($blueprint);
    Schema::website($blueprint);
    Schema::subject($blueprint);
    Schema::brand($blueprint);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(7)
        ->and($columns[0]->get('name'))->toBe('type')
        ->and($columns[0]->get('length'))->toBe(18)
        ->and($columns[0]->get('index'))->toBeTrue()
        ->and($columns[1]->get('name'))->toBe('product')
        ->and($columns[1]->get('length'))->toBe(40)
        ->and($columns[2]->get('name'))->toBe('phone')
        ->and($columns[2]->get('length'))->toBe(20)
        ->and($columns[2]->get('unique'))->toBeTrue()
        ->and($columns[3]->get('name'))->toBe('email')
        ->and($columns[3]->get('length'))->toBe(50)
        ->and($columns[3]->get('unique'))->toBeTrue()
        ->and($columns[4]->get('name'))->toBe('website')
        ->and($columns[4]->get('length'))->toBe(50)
        ->and($columns[5]->get('name'))->toBe('subject')
        ->and($columns[5]->get('length'))->toBe(70)
        ->and($columns[6]->get('name'))->toBe('brand')
        ->and($columns[6]->get('length'))->toBe(20)
        ->and($columns[6]->get('index'))->toBeTrue();
});

it('adds grid, code, status, gender, and birthdate columns', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'people');

    Schema::grid($blueprint);
    Schema::code($blueprint);
    Schema::status($blueprint);
    Schema::gender($blueprint);
    Schema::birthdate($blueprint);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(5)
        ->and($columns[0]->get('name'))->toBe('grid')
        ->and($columns[0]->get('length'))->toBe(10)
        ->and($columns[0]->get('index'))->toBeTrue()
        ->and($columns[1]->get('name'))->toBe('code')
        ->and($columns[1]->get('length'))->toBe(20)
        ->and($columns[1]->get('unique'))->toBeTrue()
        ->and($columns[2]->get('name'))->toBe('status')
        ->and($columns[2]->get('length'))->toBe(14)
        ->and($columns[2]->get('index'))->toBeTrue()
        ->and($columns[3]->get('name'))->toBe('gender')
        ->and($columns[3]->get('length'))->toBe(6)
        ->and($columns[3]->get('index'))->toBeTrue()
        ->and($columns[4]->get('name'))->toBe('birthdate')
        ->and($columns[4]->get('type'))->toBe('date')
        ->and($columns[4]->get('index'))->toBeTrue()
        ->and($columns[4]->get('nullable'))->toBeTrue();
});

it('adds boolean, tiny, small, medium, and filename columns', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'files');

    Schema::boolean($blueprint, 'is_active', true, true, false);
    Schema::tiny($blueprint, 'ext');
    Schema::small($blueprint, 'tag');
    Schema::medium($blueprint, 'hash');
    Schema::filename($blueprint, 'path');

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(5)
        ->and($columns[0]->get('name'))->toBe('is_active')
        ->and($columns[0]->get('type'))->toBe('boolean')
        ->and($columns[0]->get('default'))->toBeTrue()
        ->and($columns[0]->get('index'))->toBeTrue()
        ->and($columns[0]->get('nullable'))->toBeNull()
        ->and($columns[1]->get('name'))->toBe('ext')
        ->and($columns[1]->get('length'))->toBe(8)
        ->and($columns[2]->get('name'))->toBe('tag')
        ->and($columns[2]->get('length'))->toBe(16)
        ->and($columns[3]->get('name'))->toBe('hash')
        ->and($columns[3]->get('length'))->toBe(32)
        ->and($columns[4]->get('name'))->toBe('path')
        ->and($columns[4]->get('length'))->toBe(100);
});

it('adds an enum column with allowed values', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'users');

    Schema::ofEnum($blueprint, 'role', ['admin', 'member'], true, false, true);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(1)
        ->and($columns[0]->get('name'))->toBe('role')
        ->and($columns[0]->get('type'))->toBe('enum')
        ->and($columns[0]->get('allowed'))->toBe(['admin', 'member'])
        ->and($columns[0]->get('index'))->toBeTrue()
        ->and($columns[0]->get('nullable'))->toBeNull()
        ->and($columns[0]->get('unique'))->toBeTrue();
});

it('adds time, date, day, and json columns', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'schedules');

    Schema::ofTime($blueprint);
    Schema::ofDate($blueprint);
    Schema::ofDay($blueprint);
    Schema::ofJson($blueprint, 'payload', false);

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(4)
        ->and($columns[0]->get('name'))->toBe('time')
        ->and($columns[0]->get('type'))->toBe('time')
        ->and($columns[0]->get('index'))->toBeTrue()
        ->and($columns[1]->get('name'))->toBe('date')
        ->and($columns[1]->get('type'))->toBe('date')
        ->and($columns[1]->get('index'))->toBeTrue()
        ->and($columns[2]->get('name'))->toBe('day')
        ->and($columns[2]->get('type'))->toBe('enum')
        ->and($columns[2]->get('allowed'))->toHaveCount(7)
        ->and($columns[3]->get('name'))->toBe('payload')
        ->and($columns[3]->get('type'))->toBe('json')
        ->and($columns[3]->get('nullable'))->toBeNull();
});

it('adds driver-specific virtual json key columns', function (string $driver, string $expectedExpression): void {
    Schema::setDriver($driver);

    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'events');

    Schema::ofJsonKeyIndex($blueprint, 'meta', 'source');
    Schema::ofJsonKeyUnique($blueprint, 'meta', 'external_id', 64, 'ext_id');

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(2)
        ->and($columns[0]->get('name'))->toBe('meta_source')
        ->and($columns[0]->get('virtualAs'))->toBe($expectedExpression)
        ->and($columns[0]->get('index'))->toBeTrue()
        ->and($columns[0]->get('nullable'))->toBeTrue()
        ->and($columns[1]->get('name'))->toBe('ext_id')
        ->and($columns[1]->get('length'))->toBe(64)
        ->and($columns[1]->get('unique'))->toBeTrue();
})->with([
    'mysql' => ['mysql', "JSON_UNQUOTE(JSON_EXTRACT(`meta`, '$.source'))"],
    'mariadb' => ['mariadb', "JSON_UNQUOTE(JSON_EXTRACT(`meta`, '$.source'))"],
    'sqlite' => ['sqlite', "json_extract(\"meta\", '$.source')"],
    'pgsql' => ['pgsql', "(meta->>'source')"],
    'sqlsrv' => ['sqlsrv', "JSON_VALUE(meta, '$.source')"],
]);

it('adds period columns as date, time, or day', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'shifts');

    Schema::period($blueprint, 'shift_date');
    Schema::period($blueprint, 'shift_time', 'time');
    Schema::period($blueprint, 'shift_day', 'day');

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(3)
        ->and($columns[0]->get('name'))->toBe('shift_date')
        ->and($columns[0]->get('type'))->toBe('date')
        ->and($columns[1]->get('name'))->toBe('shift_time')
        ->and($columns[1]->get('type'))->toBe('time')
        ->and($columns[2]->get('name'))->toBe('shift_day')
        ->and($columns[2]->get('type'))->toBe('enum');
});

it('adds bindTo, foreign, and foreignSelf columns', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $blueprint = new Blueprint($connection, 'categories');

    Schema::bindTo($blueprint, 'owner_puid');
    Schema::bindTo($blueprint, 'owner_bind', 'bind');
    Schema::foreign($blueprint, 'related_user', 'bind', 36, 'owner_bind');
    Schema::foreignSelf($blueprint, 'parents');

    $columns = $blueprint->getColumns();
    expect($columns)->toHaveCount(4)
        ->and($columns[0]->get('name'))->toBe('owner_puid')
        ->and($columns[0]->get('length'))->toBe(26)
        ->and($columns[1]->get('name'))->toBe('owner_bind')
        ->and($columns[1]->get('length'))->toBe(36)
        ->and($columns[2]->get('name'))->toBe('related_user_bind')
        ->and($columns[2]->get('after'))->toBe('owner_bind')
        ->and($columns[2]->get('index'))->toBeTrue()
        ->and($columns[3]->get('name'))->toBe('parent_bind')
        ->and($columns[3]->get('index'))->toBeTrue();
});

it('adds digital, physical, and all contact columns', function (): void {
    $connection = resolve(ConnectionResolverInterface::class)->connection();
    $connection->useDefaultSchemaGrammar();

    $digital = new Blueprint($connection, 'leads');
    Schema::digitalContacts($digital);
    expect($digital->getColumns())->toHaveCount(2);

    $physical = new Blueprint($connection, 'warehouses');
    Schema::physicalContacts($physical);
    expect($physical->getColumns())->toHaveCount(7);

    $all = new Blueprint($connection, 'customers');
    Schema::contacts($all);
    expect($all->getColumns())->toHaveCount(9);
});
