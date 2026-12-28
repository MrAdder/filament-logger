<?php

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use MrAdder\FilamentLogger\Jobs\GenerateActivityExport;
use MrAdder\FilamentLogger\Models\ExportPreset;
use MrAdder\FilamentLogger\Resources\ActivityResource;
use MrAdder\FilamentLogger\Support\ActivityExporter;
use MrAdder\FilamentLogger\Support\ActivityExportNotifier;
use MrAdder\FilamentLogger\Support\ActivityExportPresetManager;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TenantActivity;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TestTeam;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TestUser;
use Spatie\Activitylog\Models\Activity as ActivityModel;

/**
 * An export has to contain exactly the rows its author was looking at: no more
 * (that is a data leak) and no fewer.
 */
function fidelityPage(?string $tab = null, ?array $filters = null): object
{
    $class = (new ReflectionMethod(ActivityResource::class, 'getListActivitiesPage'))->invoke(null);

    $page = new $class;
    $page->activeTab = $tab;
    $page->bootedInteractsWithTable();

    if ($filters !== null) {
        $page->tableFilters = array_replace_recursive($page->tableFilters ?? [], $filters);
    }

    return $page;
}

function fidelityActivity(string $description, array $attributes = []): ActivityModel
{
    return ActivityModel::create([
        'log_name' => 'Resource',
        'event' => 'Updated',
        'description' => $description,
        ...$attributes,
    ]);
}

/**
 * Trigger an export, push the job through a real serialize round trip, run it,
 * and return the exported descriptions.
 *
 * @return array<int, string>
 */
function runQueuedExport(Closure $trigger, ?Closure $beforeWorker = null): array
{
    Bus::fake();

    expect($trigger())->toBeNull();

    $payload = serialize(Bus::dispatched(GenerateActivityExport::class)->sole());

    if ($beforeWorker !== null) {
        $beforeWorker();
    }

    unserialize($payload)->handle(app(ActivityExporter::class), app(ActivityExportNotifier::class));

    $file = collect(Storage::disk('exports')->allFiles())->sole();

    return array_column(json_decode(Storage::disk('exports')->get($file), true), 'description');
}

beforeEach(function () {
    Storage::fake('exports');

    config()->set([
        'filament-logger.exports.enabled' => true,
        'filament-logger.exports.ability' => null,
        'filament-logger.exports.queue.enabled' => true,
        'filament-logger.exports.queue.threshold' => 0,
        'filament-logger.exports.queue.disk' => 'exports',
        'filament-logger.exports.queue.notify' => null,
    ]);
});

// ------------------------------------------------------------- queued exports

it('limits a queued export to the active tab', function () {
    fidelityActivity('risky', ['properties' => ['risk' => 'high']]);
    fidelityActivity('routine', ['properties' => ['risk' => 'low']]);

    expect(runQueuedExport(fn () => fidelityPage('high_risk')->exportJson()))->toBe(['risky']);
});

it('limits a queued export to the tenant it was requested from', function () {
    Schema::table('activity_log', function (Blueprint $table): void {
        $table->unsignedBigInteger('team_id')->nullable();
    });
    Schema::create('teams', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });

    config()->set('activitylog.activity_model', TenantActivity::class);

    $acme = TestTeam::create(['name' => 'Acme']);
    $rival = TestTeam::create(['name' => 'Rival']);

    foreach ([[$acme, 'acme activity'], [$rival, 'rival activity']] as [$team, $description]) {
        TenantActivity::query()->insert([
            'description' => $description,
            'team_id' => $team->getKey(),
            'created_at' => now(),
        ]);
    }

    $panel = Panel::make()->id('tenant')->path('tenant')
        ->tenant(TestTeam::class, ownershipRelationship: 'team');

    Filament::setCurrentPanel($panel);
    Filament::setTenant($acme, isQuiet: true);

    // Filament 4 and 5 scope through a global scope that middleware registers;
    // Filament 3 scopes in getEloquentQuery().
    if (method_exists(ActivityResource::class, 'registerTenancyModelGlobalScope')) {
        ActivityResource::registerTenancyModelGlobalScope($panel);
    }

    $descriptions = runQueuedExport(
        fn () => fidelityPage()->exportJson(),
        // A queue worker has no tenant.
        fn () => Filament::setTenant(null, isQuiet: true),
    );

    expect($descriptions)->toBe(['acme activity']);
});

it('applies table filters and the chosen preset to a queued export', function () {
    config()->set('filament-logger.exports.presets', [
        'deletes' => ['label' => 'Deletes', 'filters' => ['events' => ['Deleted']]],
    ]);

    fidelityActivity('wanted', ['log_name' => 'Access', 'event' => 'Deleted']);
    fidelityActivity('wrong log', ['log_name' => 'Resource', 'event' => 'Deleted']);
    fidelityActivity('wrong event', ['log_name' => 'Access', 'event' => 'Updated']);

    $page = fidelityPage(filters: ['log_name' => ['value' => 'Access']]);
    $run = new ReflectionMethod($page, 'runPresetExport');

    expect(runQueuedExport(fn () => $run->invoke($page, 'json', ['preset' => 'deletes'])))->toBe(['wanted']);
});

it('still runs jobs queued before the scope existed', function () {
    fidelityActivity('login', ['log_name' => 'Access']);
    fidelityActivity('update');

    $payload = serialize(new GenerateActivityExport(format: 'json', criteria: ['log_name' => 'Access']));
    $legacy = preg_replace('/s:5:"scope";N;/', '', $payload, 1, $removed);
    $legacy = preg_replace_callback('/^(O:\d+:"[^"]+":)(\d+)/', fn (array $m): string => $m[1].($m[2] - $removed), $legacy);

    unserialize($legacy)->handle(app(ActivityExporter::class), app(ActivityExportNotifier::class));

    $file = collect(Storage::disk('exports')->allFiles())->sole();

    expect(array_column(json_decode(Storage::disk('exports')->get($file), true), 'description'))->toBe(['login']);
});

// -------------------------------------------------------------- saved presets

it('applies every filter of a preset saved from the table', function () {
    config()->set('filament-logger.exports.db_presets_enabled', true);

    $matching = ['log_name' => 'Access', 'properties' => ['risk' => 'high']];

    fidelityActivity('bob signed in', $matching);
    fidelityActivity('alice signed in', $matching);
    fidelityActivity('bob edited a post', ['properties' => ['risk' => 'high']]);
    fidelityActivity('bob looked around', ['log_name' => 'Access', 'properties' => ['risk' => 'low']]);

    ExportPreset::create([
        'key' => 'bob',
        'label' => 'Bob',
        'columns' => ['description'],
        'filters' => [
            'search' => ['query' => 'bob'],
            'log_name' => ['value' => 'Access'],
            'risk' => ['risk' => 'high'],
            'created_at' => ['logged_at' => null, 'preset' => 'last_7_days'],
        ],
    ]);

    $query = ActivityExportPresetManager::apply(ActivityModel::query(), ActivityExportPresetManager::saved()['bob']);

    expect($query->pluck('description')->all())->toBe(['bob signed in']);
});

it('keeps applying presets written as rules', function (string|array $risk) {
    fidelityActivity('match', ['event' => 'Deleted', 'properties' => ['risk' => 'high']]);
    fidelityActivity('wrong risk', ['event' => 'Deleted', 'properties' => ['risk' => 'low']]);
    fidelityActivity('wrong event', ['properties' => ['risk' => 'high']]);

    $query = ActivityExportPresetManager::apply(ActivityModel::query(), [
        'filters' => ['events' => ['Deleted'], 'risk' => $risk],
    ]);

    expect($query->pluck('description')->all())->toBe(['match']);
})->with(['scalar risk' => 'high', 'risk list' => [['high']]]);

// --------------------------------------------------------------------- paging

it('breaks timestamp ties by key when paging an export', function () {
    config()->set('filament-logger.exports.chunk_size', 2);
    $this->travelTo(now()->startOfSecond());

    foreach (range(1, 5) as $index) {
        fidelityActivity("activity {$index}");
    }

    $handle = fopen('php://temp', 'w+b');
    DB::enableQueryLog();
    app(ActivityExporter::class)->writeTo($handle, 'json', ActivityModel::query()->latest('created_at'), ['id']);
    rewind($handle);

    $pages = collect(DB::getQueryLog())->pluck('query')->filter(fn (string $sql): bool => str_contains($sql, 'order by'));

    expect(array_column(json_decode(stream_get_contents($handle), true), 'id'))->toBe([5, 4, 3, 2, 1])
        ->and($pages)->not->toBeEmpty()
        ->and($pages->every(fn (string $sql): bool => str_contains(str_replace(['"', '`'], '', $sql), 'created_at desc, activity_log.id desc')))->toBeTrue();
});

it('does not repeat rows when activity is recorded during an export', function () {
    config()->set('filament-logger.exports.chunk_size', 2);

    foreach (range(1, 4) as $index) {
        fidelityActivity("activity {$index}");
    }

    $exporter = new class extends ActivityExporter
    {
        protected function formatRow(mixed $activity): array
        {
            fidelityActivity('recorded mid-export');

            return parent::formatRow($activity);
        }
    };

    $handle = fopen('php://temp', 'w+b');
    $exporter->writeTo($handle, 'json', ActivityModel::query()->latest('created_at')->latest('id'), ['id']);
    rewind($handle);

    expect(array_column(json_decode(stream_get_contents($handle), true), 'id'))->toBe([4, 3, 2, 1]);
});

// ------------------------------------------------------- in-panel notification

it('stores a working download action on the in-panel notification', function () {
    Schema::create('notifications', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->string('type');
        $table->morphs('notifiable');
        $table->text('data');
        $table->timestamp('read_at')->nullable();
        $table->timestamps();
    });

    config()->set('filament-logger.exports.queue.notify', 'database');

    $user = TestUser::create(['name' => 'Auditor', 'email' => 'auditor@example.test']);

    app(ActivityExportNotifier::class)->exportReady(
        userId: $user->getKey(),
        userClass: $user::class,
        disk: 'exports',
        path: "filament-logger/exports/{$user->getKey()}/report.csv",
        rows: 3,
    );

    $data = json_decode(DB::table('notifications')->sole()->data, true);

    expect($data['actions'])->toHaveCount(1)
        ->and($data['actions'][0]['name'])->toBe('download')
        ->and($data['actions'][0]['url'])->toContain('signature=');
});
