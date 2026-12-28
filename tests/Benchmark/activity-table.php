<?php

/**
 * Times the activity resource's queries against a large activity table.
 *
 *   php tests/Benchmark/activity-table.php [rows]
 *
 * It uses the test suite's database settings, so FILAMENT_LOGGER_TEST_DB picks
 * the server and every table in that database is dropped first.
 */

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use MrAdder\FilamentLogger\Resources\ActivityResource;
use MrAdder\FilamentLogger\Support\ActivityAnalytics;
use MrAdder\FilamentLogger\Support\ActivityExportCriteria;
use MrAdder\FilamentLogger\Support\ActivityExportPages;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TestUser;
use MrAdder\FilamentLogger\Tests\TestCase;
use Spatie\Activitylog\Models\Activity as ActivityModel;

require dirname(__DIR__, 2).'/vendor/autoload.php';

(new class('benchmark') extends TestCase
{
    public function boot(): void
    {
        $this->setUp();
    }
})->boot();

$rows = (int) ($argv[1] ?? 2_000_000);
$log = static fn (string $line) => fwrite(STDERR, $line."\n");

// ----------------------------------------------------------------------- seed

$started = microtime(true);
$now = now()->startOfSecond();
$window = 365 * 86400;
$events = ['Created', 'Updated', 'Updated', 'Updated', 'Deleted', 'Login', 'Login', 'Failed Login'];
$subjects = ['App\\Models\\Order', 'App\\Models\\User', 'App\\Models\\Invoice', 'App\\Models\\Product'];

foreach (range(1, 200) as $id) {
    TestUser::create(['name' => "Person {$id}", 'email' => "person{$id}@example.test"]);
}

for ($start = 0; $start < $rows; $start += 2000) {
    $batch = [];

    for ($i = $start; $i < min($start + 2000, $rows); $i++) {
        // 3% high, 7% medium, 90% low.
        $risk = match (true) {
            $i % 100 < 3 => 'high',
            $i % 100 < 10 => 'medium',
            default => 'low',
        };
        $event = $events[$i % count($events)];
        $subject = $subjects[intdiv($i, 7) % count($subjects)];
        $time = $now->copy()->subSeconds((int) (($rows - $i) / $rows * $window))->toDateTimeString();

        $batch[] = [
            'log_name' => 'Resource',
            'description' => class_basename($subject)." {$event} by Person ".($i % 200 + 1),
            'subject_type' => $subject,
            'subject_id' => $i % 50000 + 1,
            'causer_type' => TestUser::class,
            'causer_id' => $i % 200 + 1,
            'event' => $event,
            'properties' => json_encode([
                'old' => ['status' => 'pending', 'total' => $i % 900, 'note' => str_repeat('previous value ', 6)],
                'attributes' => ['status' => 'complete', 'total' => $i % 1000, 'note' => str_repeat('current value ', 6)],
                'risk' => $risk,
                'tags' => ['resource', strtolower(class_basename($subject))],
            ]),
            'created_at' => $time,
            'updated_at' => $time,
        ];
    }

    DB::table('activity_log')->insert($batch);
}

$log(sprintf('seeded %s rows in %ds', number_format($rows), microtime(true) - $started));

// -------------------------------------------------------------------- queries

$query = static fn (): Builder => ActivityResource::getEloquentQuery();
$page = static fn (Builder $query) => $query->orderByDesc('created_at')->orderByDesc('id')->limit(10)->get();
$analytics = new ActivityAnalytics;
$search = static fn (string $term): Builder => ActivityExportCriteria::applySearch($query(), $term);

$cases = [
    'Table: first page' => fn () => $page($query()),
    'Table: total count' => fn () => $query()->count(),
    'Risk filter: first page' => fn () => $page($query()->where('properties->risk', 'high')),
    'Risk filter: count' => fn () => $query()->where('properties->risk', 'high')->count(),
    'Risk filter: first page, no matches' => fn () => $page($query()->where('properties->risk', 'critical')),
    'Search: count' => fn () => $search('Invoice Deleted')->count(),
    'Search without properties: count' => function () use ($search) {
        config()->set('filament-logger.search.include_properties', false);

        try {
            return $search('Invoice Deleted')->count();
        } finally {
            config()->set('filament-logger.search.include_properties', true);
        }
    },
    'Widget: overview, 30 days' => fn () => $analytics->overview(30),
    'Widget: trend, 30 days' => fn () => $analytics->trend(30),
    'Widget: high-risk actions, 30 days' => fn () => $analytics->highRiskActions(30, 5),
    'Filter options: subject types' => fn () => $query()->setEagerLoads([])->distinct()->pluck('subject_type'),
    'Export: first 500 rows' => fn () => $query()->orderByDesc('created_at')->orderByDesc('id')->limit(500)->get(),
    'Export: 500 rows from the middle' => function () use ($query, $rows) {
        $sorted = $query()->orderByDesc('created_at')->orderByDesc('id');
        $middle = ActivityModel::query()->findOrFail(intdiv($rows, 2));

        return ActivityExportPages::for($sorted, 500)?->after($sorted, $middle, dated: true)->limit(500)->get();
    },
];

$measure = static function () use ($cases): array {
    return array_map(static function (Closure $case): float {
        $case(); // Warm the cache.
        $times = [];

        // Slow queries vary little, so stop once five seconds have been spent.
        for ($run = 0; $run < 5 && array_sum($times) < 5000; $run++) {
            $started = hrtime(true);
            $case();
            $times[] = (hrtime(true) - $started) / 1e6;
        }

        sort($times);

        return $times[intdiv(count($times), 2)];
    }, $cases);
};

$migrate = static function (string $name) use ($log): void {
    $started = microtime(true);
    (require glob(dirname(__DIR__, 2)."/database/migrations/*_{$name}.php")[0])->up();
    $log(sprintf('%s in %ds', $name, microtime(true) - $started));
};

$analyze = static fn () => DB::statement(match (DB::getDriverName()) {
    'mysql', 'mariadb' => 'analyze table activity_log',
    'pgsql' => 'vacuum analyze activity_log',
    default => 'analyze',
});

$analyze();
$results = ['Spatie only' => $measure()];

$migrate('add_filament_logger_indexes_to_activity_log_table');
$analyze();
$results['+ date indexes'] = $measure();

$migrate('add_filament_logger_risk_index_to_activity_log_table');
$analyze();
$results['+ risk index'] = $measure();

$format = static fn (float $ms): string => $ms >= 1000 ? number_format($ms / 1000, 1).' s' : number_format($ms, $ms < 10 ? 1 : 0).' ms';

echo '| Query | '.implode(' | ', array_keys($results))." |\n|---|---:|---:|---:|\n";

foreach (array_keys($cases) as $name) {
    echo "| {$name} | ".implode(' | ', array_map(static fn (array $set): string => $format($set[$name]), $results))." |\n";
}
