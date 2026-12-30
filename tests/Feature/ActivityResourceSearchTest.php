<?php

use Illuminate\Database\Eloquent\Builder;
use MrAdder\FilamentLogger\Support\ActivityExportCriteria;
use MrAdder\FilamentLogger\Support\ActivityFilterPresetManager;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TestUser;
use Spatie\Activitylog\Models\Activity as ActivityModel;

/**
 * These exercise the shared search implementation the resource filter, the
 * direct export, and the queued export all run through, rather than a copy of
 * the query written for the test.
 */
function searchActivities(string $term): array
{
    /** @var Builder<ActivityModel> $query */
    $query = ActivityModel::query();

    return ActivityExportCriteria::applySearch($query, $term)->pluck('id')->all();
}

function seedSearchableActivities(): array
{
    $user = TestUser::create(['name' => 'Dana Scully', 'email' => 'dana@example.test']);

    $email = ActivityModel::create([
        'log_name' => 'Resource',
        'description' => 'Updated email address for user',
        'subject_type' => 'App\\Models\\User',
        'subject_id' => 1,
        'event' => 'Updated',
        'properties' => ['tags' => ['email', 'user']],
    ]);

    $order = ActivityModel::create([
        'log_name' => 'Resource',
        'description' => 'Deleted order #42',
        'subject_type' => 'App\\Models\\Order',
        'subject_id' => 42,
        'event' => 'Deleted',
        'properties' => ['tags' => ['order', 'refundable-xyz']],
    ]);

    $byUser = ActivityModel::create([
        'log_name' => 'Resource',
        'description' => 'Archived report',
        'event' => 'Updated',
        'causer_type' => $user::class,
        'causer_id' => $user->getKey(),
    ]);

    return ['email' => $email, 'order' => $order, 'byUser' => $byUser];
}

it('matches on the description', function () {
    ['email' => $email, 'order' => $order] = seedSearchableActivities();

    $results = searchActivities('email address');

    expect($results)->toContain($email->id)
        ->and($results)->not->toContain($order->id);
});

it('matches on the subject type', function () {
    ['order' => $order, 'email' => $email] = seedSearchableActivities();

    $results = searchActivities('Order');

    expect($results)->toContain($order->id)
        ->and($results)->not->toContain($email->id);
});

it('matches on the causer name', function () {
    ['byUser' => $byUser, 'order' => $order] = seedSearchableActivities();

    $results = searchActivities('Scully');

    expect($results)->toContain($byUser->id)
        ->and($results)->not->toContain($order->id);
});

it('matches inside the properties payload', function () {
    ['order' => $order, 'byUser' => $byUser] = seedSearchableActivities();

    // Appears only in the tags, so a match proves the JSON column was scanned.
    $results = searchActivities('refundable-xyz');

    expect($results)->toContain($order->id)
        ->and($results)->not->toContain($byUser->id);
});

it('skips the properties scan when it is disabled', function () {
    config()->set('filament-logger.search.include_properties', false);

    ['order' => $order] = seedSearchableActivities();

    expect(searchActivities('refundable-xyz'))->not->toContain($order->id);
});

it('returns everything for an empty term', function () {
    seedSearchableActivities();

    expect(searchActivities(''))->toHaveCount(3);
});

it('is reachable through the resource filter', function () {
    ['email' => $email, 'order' => $order] = seedSearchableActivities();

    $filters = (new ReflectionMethod(
        config('filament-logger.activity_resource'),
        'getTableFilters',
    ))->invoke(null);

    $search = collect($filters)->first(fn ($filter): bool => $filter->getName() === 'search');

    expect($search)->not->toBeNull();

    /** @var Builder<ActivityModel> $query */
    $query = ActivityModel::query();

    // Run the filter's own query callback, which is what the table applies.
    $results = $search->apply($query, ['query' => 'email address'])
        ->pluck('id')
        ->all();

    expect($results)->toContain($email->id)
        ->and($results)->not->toContain($order->id);
});

it('ignores case', function (string $term, string $expected) {
    $activities = seedSearchableActivities();

    expect(searchActivities($term))->toBe([$activities[$expected]->id]);
})->with([
    'description' => ['EMAIL ADDRESS', 'email'],
    'causer name' => ['scully', 'byUser'],
]);

it('ignores case in the subject type', function () {
    $invoice = ActivityModel::create(['description' => 'Archived', 'subject_type' => 'App\\Models\\Invoice', 'subject_id' => 1]);
    seedSearchableActivities();

    expect(searchActivities('INVOICE'))->toBe([$invoice->id]);
});

it('ignores case in description presets', function () {
    ['email' => $email] = seedSearchableActivities();

    $query = ActivityFilterPresetManager::apply(ActivityModel::query(), ['description_contains' => ['UPDATED email', 'nothing']]);

    expect($query->pluck('id')->all())->toBe([$email->id]);
});

it('takes the search term literally', function (string $term, array $match, array $other) {
    actingAsSensitiveDataViewer();

    $activity = ActivityModel::create(['description' => 'match', ...$match]);
    ActivityModel::create(['description' => 'other', ...$other]);

    expect(searchActivities($term))->toBe([$activity->id]);
})->with([
    'class name in the subject type' => ['App\\Models\\User', ['subject_type' => 'App\\Models\\User'], ['subject_type' => 'App\\Models\\Order']],
    'class name in the description' => ['App\\Models\\User', ['description' => 'Updated App\\Models\\User'], []],
    'class name in the properties' => ['App\\Models\\User', ['properties' => ['type' => 'App\\Models\\User']], []],
    'percent sign' => ['100%', ['description' => 'Reached 100% of quota'], ['description' => 'Imported 1000 rows']],
    'underscore' => ['user_id', ['description' => 'Changed user_id'], ['description' => 'Changed user id']],
    'exclamation mark' => ['Failed!', ['description' => 'Failed! Retrying'], ['description' => 'Failed once']],
]);

it('finds class names in the old and new values', function (string $filter, string $section) {
    actingAsSensitiveDataViewer();

    $activity = ActivityModel::create([
        'description' => 'match',
        'properties' => [$section => ['owner_type' => 'App\\Models\\User']],
    ]);
    ActivityModel::create(['description' => 'other', 'properties' => [$section => ['owner_type' => 'App\\Models\\Team']]]);

    $query = ActivityExportCriteria::fromArray([$filter => 'App\\Models\\User'])->apply(ActivityModel::query());

    expect($query->pluck('id')->all())->toBe([$activity->id]);
})->with(['old' => ['old', 'old'], 'new' => ['new', 'attributes']]);

it('looks people up once instead of for every activity', function () {
    ['byUser' => $byUser] = seedSearchableActivities();

    $query = ActivityExportCriteria::applySearch(ActivityModel::query(), 'scully');

    expect($query->toSql())->not->toContain('exists')
        ->and($query->pluck('id')->all())->toBe([$byUser->id]);
});

it('still finds everyone when very many people match', function () {
    ['byUser' => $byUser] = seedSearchableActivities();

    foreach (array_chunk(array_map(fn (int $i): array => ['name' => "Scully {$i}"], range(1, 1001)), 500) as $users) {
        TestUser::query()->insert($users);
    }

    $last = ActivityModel::create([
        'description' => 'by the last match',
        'causer_type' => TestUser::class,
        'causer_id' => TestUser::query()->max('id'),
    ]);

    expect(searchActivities('scully'))->toBe([$byUser->id, $last->id]);
});
