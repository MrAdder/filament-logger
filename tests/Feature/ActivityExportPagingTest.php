<?php

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use MrAdder\FilamentLogger\Support\ActivityExporter;
use Spatie\Activitylog\Models\Activity as ActivityModel;

/**
 * An audit export that silently misses a row is worse than a slow one, so these
 * compare what is written with the whole result read in a single query.
 */
function pagedExportIds(Builder $query, ?ActivityExporter $exporter = null): array
{
    config()->set('filament-logger.exports.chunk_size', 2);

    $handle = fopen('php://temp', 'w+b');
    ($exporter ?? new ActivityExporter)->writeTo($handle, 'json', $query, ['id']);
    rewind($handle);

    return array_column(json_decode(stream_get_contents($handle), true), 'id');
}

function insertActivityAt(?string ...$dates): void
{
    foreach ($dates as $date) {
        DB::table('activity_log')->insert([
            'log_name' => 'Resource',
            'description' => 'row',
            'properties' => '{}',
            'created_at' => $date,
        ]);
    }
}

beforeEach(fn () => insertActivityAt(
    '2026-03-02 10:00:00',
    null,
    '2026-03-01 10:00:00',
    '2026-03-02 10:00:00',
    '2026-03-02 10:00:00',
    '2026-03-04 10:00:00',
    null,
    '2026-03-02 10:00:00',
    null,
    '2026-03-03 10:00:00',
));

it('exports every row once and in order', function (Closure $sort) {
    $query = $sort(ActivityModel::query());
    $expected = (clone $query)->pluck('id')->all();

    expect($expected)->toHaveCount(10)
        ->and(pagedExportIds($query))->toBe($expected);
})->with([
    'newest first' => fn (Builder $query) => $query->orderByDesc('created_at')->orderByDesc('id'),
    'oldest first' => fn (Builder $query) => $query->orderBy('created_at')->orderBy('id'),
    'mixed directions' => fn (Builder $query) => $query->orderByDesc('activity_log.created_at')->orderBy('activity_log.id'),
    'by key' => fn (Builder $query) => $query->orderByDesc('id'),
    'by another column' => fn (Builder $query) => $query->orderBy('log_name')->orderByDesc('created_at')->orderBy('id'),
    'by an expression' => fn (Builder $query) => $query->orderByRaw('length(description)')->orderBy('id'),
]);

it('continues from the last row instead of counting past earlier ones', function () {
    DB::enableQueryLog();
    pagedExportIds(ActivityModel::query()->latest('created_at'));

    expect(collect(DB::getQueryLog())->pluck('query')->filter(fn (string $sql): bool => str_contains($sql, 'offset')))->toBeEmpty();
});

it('keeps going when rows already exported are pruned', function () {
    $query = ActivityModel::query()->latest('created_at')->latest('id');
    $expected = (clone $query)->pluck('id')->all();

    $exporter = new class extends ActivityExporter
    {
        protected function formatRow(mixed $activity): array
        {
            $row = parent::formatRow($activity);
            DB::table('activity_log')->where('id', $activity->getKey())->delete();

            return $row;
        }
    };

    expect(pagedExportIds($query, $exporter))->toBe($expected);
});

it('does not lose rows in the hour a clock change repeats', function (bool $indexed) {
    DB::table('activity_log')->delete();

    if ($indexed) {
        Schema::table('activity_log', fn (Blueprint $table) => $table->index('created_at'));
    }

    DB::statement("set time_zone = '+00:00'");

    insertActivityAt('2026-10-24 12:00:00', '2026-10-24 12:00:00');

    // In London, 01:00 to 01:59 happens twice on this night.
    foreach (['00', '01'] as $hour) {
        insertActivityAt("2026-10-25 {$hour}:10:00", "2026-10-25 {$hour}:30:00", "2026-10-25 {$hour}:50:00");
    }

    insertActivityAt('2026-10-25 12:00:00', '2026-10-25 13:00:00', '2026-10-25 14:00:00');
    DB::statement("set time_zone = 'Europe/London'");
    $ids = DB::table('activity_log')->orderBy('id')->pluck('id')->all();

    expect(pagedExportIds(ActivityModel::query()->orderBy('created_at')))->toBe($ids)
        ->and(pagedExportIds(ActivityModel::query()->latest('created_at')))->toBe(array_reverse($ids));
})->with(['with an index' => true, 'without an index' => false])->skip(fn (): bool => DB::getDriverName() !== 'mysql', 'Only MySQL compares timestamps in local time.');
