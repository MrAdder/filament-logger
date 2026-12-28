<?php

use Illuminate\Database\Eloquent\Relations\Relation;
use MrAdder\FilamentLogger\Resources\ActivityResource;
use MrAdder\FilamentLogger\Resources\ActivityResource\Pages\ViewActivity;
use MrAdder\FilamentLogger\Support\ActivityExportCriteria;
use MrAdder\FilamentLogger\Support\ActivityExporter;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TestUser;
use Spatie\Activitylog\Models\Activity as ActivityModel;

/**
 * The log outlives the code that wrote it, so entries can name model classes
 * that no longer exist.
 */
beforeEach(function () {
    $this->user = TestUser::create(['name' => 'Dana', 'email' => 'dana@example.test']);

    ActivityModel::create([
        'description' => 'orphaned',
        'subject_type' => 'App\\Models\\RemovedPost',
        'subject_id' => 7,
        'causer_type' => 'App\\Models\\RemovedUser',
        'causer_id' => $this->user->getKey(),
    ]);

    ActivityModel::create([
        'description' => 'intact',
        'causer_type' => TestUser::class,
        'causer_id' => $this->user->getKey(),
    ]);
});

it('exports entries whose subject or causer class is gone', function () {
    $handle = fopen('php://temp', 'w+b');
    app(ActivityExporter::class)->writeTo($handle, 'json', ActivityModel::query()->orderBy('id'));
    rewind($handle);

    [$orphaned, $intact] = json_decode(stream_get_contents($handle), true);

    expect($orphaned)->toMatchArray([
        'subject_type' => 'App\\Models\\RemovedPost',
        'causer_type' => 'App\\Models\\RemovedUser',
        'causer_name' => null,
    ])->and($intact['causer_name'])->toBe('Dana');
});

it('loads the resource query when a causer class is gone', function () {
    $rows = ActivityResource::getEloquentQuery()->orderBy('id')->get();

    expect($rows)->toHaveCount(2)
        ->and($rows[0]->causer)->toBeNull()
        ->and($rows[1]->causer->is($this->user))->toBeTrue();
});

it('searches when a causer class is gone', function (string $term, array $expected) {
    $query = ActivityExportCriteria::applySearch(ActivityModel::query(), $term);

    expect($query->pluck('description')->all())->toBe($expected);
})->with([
    'causer name' => ['Dana', ['intact']],
    'description' => ['orphaned', ['orphaned']],
]);

it('searches when every causer class is gone', function () {
    ActivityModel::query()->where('description', 'intact')->delete();

    $query = ActivityExportCriteria::applySearch(ActivityModel::query(), 'orphaned');

    expect($query->pluck('description')->all())->toBe(['orphaned']);
});

it('still resolves causers stored under a morph alias', function () {
    $original = Relation::morphMap();
    Relation::morphMap(['member' => TestUser::class]);

    try {
        ActivityModel::create([
            'description' => 'aliased',
            'causer_type' => 'member',
            'causer_id' => $this->user->getKey(),
        ]);

        $row = ActivityResource::getEloquentQuery()->where('description', 'aliased')->first();
        $matches = ActivityExportCriteria::applySearch(ActivityModel::query(), 'Dana')->pluck('description')->all();
    } finally {
        Relation::morphMap($original, false);
    }

    expect($row->causer->is($this->user))->toBeTrue()
        ->and($matches)->toContain('aliased');
});

it('keeps the view page working when Livewire restores a record whose causer class is gone', function () {
    $page = new ViewActivity;
    $page->record = ActivityModel::query()->where('description', 'orphaned')->first();
    $page->hydrate();

    expect($page->record->causer)->toBeNull();
});
