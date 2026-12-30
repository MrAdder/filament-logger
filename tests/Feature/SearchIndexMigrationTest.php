<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use MrAdder\FilamentLogger\Support\ActivityExportCriteria;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TestUser;
use Spatie\Activitylog\Models\Activity as ActivityModel;

const SEARCH_INDEX = 'activity_log_search_index';

function searchIndexMigration(): Migration
{
    return require dirname(__DIR__, 2).'/database/migrations/2026_12_28_000001_add_filament_logger_search_index_to_activity_log_table.php';
}

it('adds the search index on Postgres only and removes it again', function () {
    searchIndexMigration()->up();
    searchIndexMigration()->up();
    expect(Schema::hasIndex('activity_log', SEARCH_INDEX))->toBe(DB::getDriverName() === 'pgsql');

    searchIndexMigration()->down();
    searchIndexMigration()->down();
    expect(Schema::hasIndex('activity_log', SEARCH_INDEX))->toBeFalse();
});

it('does nothing without an activity table', function () {
    Schema::drop('activity_log');
    searchIndexMigration()->up();

    expect(Schema::hasTable('activity_log'))->toBeFalse();
});

it('is used by the search, whichever field matches', function () {
    actingAsSensitiveDataViewer();

    $user = TestUser::create(['name' => 'Dana Scully']);
    ActivityModel::create(['description' => 'Order Updated', 'properties' => []]);
    ActivityModel::create(['description' => 'other', 'subject_type' => 'App\\Models\\Order', 'properties' => []]);
    ActivityModel::create(['description' => 'other', 'properties' => ['class' => 'App\\Models\\Order']]);
    ActivityModel::create(['description' => 'other', 'properties' => [], 'causer_type' => TestUser::class, 'causer_id' => $user->id]);
    ActivityModel::create(['description' => 'unrelated', 'properties' => []]);

    $search = fn (string $term) => ActivityExportCriteria::applySearch(ActivityModel::query(), $term)->orderBy('id');
    $terms = ['order', 'Models\\Order', 'scully', 'ord', 'r', '%', 'nothing'];
    $before = array_map(fn (string $term): array => $search($term)->pluck('id')->all(), $terms);

    searchIndexMigration()->up();
    DB::statement('set enable_seqscan = off');
    DB::statement('set enable_indexscan = off');

    expect(array_map(fn (string $term): array => $search($term)->pluck('id')->all(), $terms))->toBe($before)
        ->and($before[0])->toHaveCount(3)
        ->and($before[2])->toHaveCount(1);

    foreach (['Models\\Order', 'scully'] as $term) {
        $query = $search($term);

        expect(json_encode(DB::select('explain '.$query->toSql(), $query->getBindings())))->toContain(SEARCH_INDEX);
    }
})->skip(fn (): bool => DB::getDriverName() !== 'pgsql', 'Only Postgres has trigram indexes.');

it('is used by the search of a viewer who may only search tags', function () {
    ActivityModel::create(['description' => 'tagged', 'properties' => ['tags' => ['refund'], 'note' => 'hidden']]);

    searchIndexMigration()->up();
    DB::statement('set enable_seqscan = off');
    DB::statement('set enable_indexscan = off');

    $query = ActivityExportCriteria::applySearch(ActivityModel::query(), 'refund');

    expect($query->pluck('description')->all())->toBe(['tagged'])
        ->and(ActivityExportCriteria::applySearch(ActivityModel::query(), 'hidden')->count())->toBe(0)
        ->and(json_encode(DB::select('explain '.$query->toSql(), $query->getBindings())))->toContain(SEARCH_INDEX);
})->skip(fn (): bool => DB::getDriverName() !== 'pgsql', 'Only Postgres has trigram indexes.');
