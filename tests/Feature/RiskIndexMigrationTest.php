<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use MrAdder\FilamentLogger\Resources\ActivityResource;
use Spatie\Activitylog\Models\Activity as ActivityModel;

const RISK_INDEX = 'activity_log_risk_created_at_index';

function riskIndexMigration(): Migration
{
    return require dirname(__DIR__, 2).'/database/migrations/2026_12_28_000000_add_filament_logger_risk_index_to_activity_log_table.php';
}

it('adds the index once and removes it again', function () {
    $migration = riskIndexMigration();

    $migration->up();
    $migration->up();
    expect(Schema::hasIndex('activity_log', RISK_INDEX))->toBeTrue();

    $migration->down();
    $migration->down();
    expect(Schema::hasIndex('activity_log', RISK_INDEX))->toBeFalse();
});

it('does nothing without an activity table', function () {
    Schema::drop('activity_log');

    riskIndexMigration()->up();
    riskIndexMigration()->down();

    expect(Schema::hasTable('activity_log'))->toBeFalse();
});

it('is used by the risk filter and leaves its results alone', function () {
    foreach (['high', 'low', 'low', null] as $risk) {
        ActivityModel::create([
            'log_name' => 'Resource',
            'description' => $risk ?? 'none',
            'properties' => $risk === null ? [] : ['risk' => $risk],
        ]);
    }

    riskIndexMigration()->up();

    $query = ActivityResource::getEloquentQuery()->where('properties->risk', 'high');

    expect($query->pluck('description')->all())->toBe(['high']);

    // Postgres reads small tables whole unless told not to.
    if (DB::getDriverName() === 'pgsql') {
        DB::statement('set enable_seqscan = off');
    }

    $explain = DB::getDriverName() === 'sqlite' ? 'explain query plan ' : 'explain ';

    expect(json_encode(DB::select($explain.$query->toSql(), $query->getBindings())))->toContain(RISK_INDEX);
});
