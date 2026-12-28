<?php

namespace MrAdder\FilamentLogger\Tests;

use Filament\Facades\Filament;
use Filament\FilamentServiceProvider;
use Filament\Panel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\DynamicComponent;
use Livewire\LivewireServiceProvider;
use MrAdder\FilamentLogger\FilamentLogger;
use MrAdder\FilamentLogger\FilamentLoggerServiceProvider;
use MrAdder\FilamentLogger\Support\ActivityAlertRules;
use MrAdder\FilamentLogger\Support\ActivityDisplay;
use MrAdder\FilamentLogger\Support\ActivitylogCompat;
use Orchestra\Testbench\TestCase as Orchestra;
use ReflectionProperty;
use Spatie\Activitylog\ActivitylogServiceProvider as SpatieActivitylogServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        // The extension registries are static. Tests run in random order, so a
        // hook registered by one file must not leak into another.
        ActivityDisplay::flush();
        ActivityAlertRules::flush();
        FilamentLogger::describeUsing(null);

        // Laravel keeps the Blade compiler of the first application that renders
        // a dynamic component, which does not know components registered later.
        (new ReflectionProperty(DynamicComponent::class, 'compiler'))->setValue(null, null);

        Filament::setCurrentPanel(
            Panel::make()
                ->id('test')
                ->path('test')
        );

        $this->setUpDatabaseTables();
    }

    protected function getPackageProviders($app)
    {
        return [
            FilamentServiceProvider::class,
            FilamentLoggerServiceProvider::class,
            LivewireServiceProvider::class,
            SpatieActivitylogServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        // Signed routes (queued export downloads) need an encryption key.
        config()->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        config()->set('auth.providers.users.model', Fixtures\Models\TestUser::class);

        config()->set('database.default', 'testing');
        config()->set('database.connections.testing', $this->databaseConnection());
    }

    /**
     * SQLite in memory by default. Set FILAMENT_LOGGER_TEST_DB to `mysql` or
     * `pgsql` to use a server instead; every table in that database is dropped
     * before each test, so point it at one that holds nothing else.
     *
     * @return array<string, mixed>
     */
    protected function databaseConnection(): array
    {
        $driver = getenv('FILAMENT_LOGGER_TEST_DB') ?: 'sqlite';

        if ($driver === 'sqlite') {
            return [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ];
        }

        return [
            'driver' => $driver,
            'host' => getenv('FILAMENT_LOGGER_TEST_DB_HOST') ?: '127.0.0.1',
            'port' => getenv('FILAMENT_LOGGER_TEST_DB_PORT') ?: ($driver === 'pgsql' ? '5432' : '3306'),
            'database' => 'filament_logger_test',
            'username' => 'filament_logger',
            'password' => 'secret',
            'charset' => $driver === 'pgsql' ? 'utf8' : 'utf8mb4',
            'prefix' => '',
            'strict' => true,
        ];
    }

    protected function setUpDatabaseTables(): void
    {
        Schema::dropAllTables();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->timestamps();
        });

        Schema::create(config('activitylog.table_name', 'activity_log'), function (Blueprint $table): void {
            $table->id();
            $table->string('log_name')->nullable();
            $table->text('description');
            $table->nullableMorphs('subject');
            $table->nullableMorphs('causer');
            $table->string('event')->nullable();

            // v5 replaced the batch system with a column for tracked changes.
            if (ActivitylogCompat::usesAttributeChanges()) {
                $table->json('attribute_changes')->nullable();
            } else {
                $table->uuid('batch_uuid')->nullable();
            }

            $table->json('properties')->nullable();
            $table->timestamps();
        });

        Schema::create('test_records', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->integer('counter')->default(0);
            $table->string('remember_token')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        /** @var Migration $migration */
        $migration = require dirname(__DIR__).'/database/migrations/2026_05_26_000000_create_export_presets_table.php';
        $migration->up();
    }
}
