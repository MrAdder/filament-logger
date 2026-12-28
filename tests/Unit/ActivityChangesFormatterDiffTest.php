<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ComponentAttributeBag;
use MrAdder\FilamentLogger\Support\ActivityChangesFormatter;
use MrAdder\FilamentLogger\Tests\Fixtures\View\EntryWrapper;
use Spatie\Activitylog\Models\Activity as ActivityModel;

/**
 * The structured diff is what a reviewer actually reads on the detail page, so
 * these cover the shapes it has to render rather than only the happy path.
 */
function diffFor(array $properties): array
{
    return ActivityChangesFormatter::for(ActivityModel::create([
        'log_name' => 'Resource',
        'description' => 'Changed',
        'event' => 'Updated',
        'properties' => $properties,
    ]));
}

function rowFor(array $result, string $field): ?array
{
    return collect($result['rows'])->firstWhere('field', $field);
}

function renderDiff(array $state): string
{
    Blade::component('test-entry-wrapper', EntryWrapper::class);

    return view('filament-logger::infolists.activity-diff', [
        'attributes' => new ComponentAttributeBag,
        'entry' => null,
        'getEntryWrapperView' => fn (): string => 'test-entry-wrapper',
        'getExtraAttributes' => fn (): array => [],
        'getState' => fn (): array => $state,
    ])->render();
}

it('returns an empty structure for a missing activity', function () {
    expect(ActivityChangesFormatter::for(null))->toBe(['rows' => [], 'metadata' => []]);
});

it('pairs old and new values for a changed field', function () {
    $row = rowFor(diffFor([
        'old' => ['status' => 'paid'],
        'attributes' => ['status' => 'refunded'],
    ]), 'status');

    expect($row['old']['display'])->toBe('paid')
        ->and($row['new']['display'])->toBe('refunded')
        ->and($row['is_nested'])->toBeFalse()
        ->and($row['group'])->toBe('status');
});

it('marks a field absent from one side rather than showing it as null', function () {
    $result = diffFor([
        'old' => [],
        'attributes' => ['status' => 'refunded'],
    ]);

    $row = rowFor($result, 'status');

    expect($row['old']['empty'])->toBeTrue()
        ->and($row['old']['display'])->toBe('-')
        ->and($row['new']['empty'])->toBeFalse();
});

it('distinguishes an explicit null from an absent value', function () {
    $row = rowFor(diffFor([
        'old' => ['deleted_at' => null],
        'attributes' => ['deleted_at' => '2026-08-10'],
    ]), 'deleted_at');

    expect($row['old']['display'])->toBe('null')
        ->and($row['old']['empty'])->toBeFalse();
});

it('renders booleans readably', function () {
    $row = rowFor(diffFor([
        'old' => ['is_active' => true],
        'attributes' => ['is_active' => false],
    ]), 'is_active');

    expect($row['old']['display'])->toBe('true')
        ->and($row['new']['display'])->toBe('false');
});

it('flattens nested payloads into dotted paths', function () {
    $result = diffFor([
        'old' => ['meta' => ['address' => ['city' => 'Leeds']]],
        'attributes' => ['meta' => ['address' => ['city' => 'York']]],
    ]);

    $row = rowFor($result, 'meta.address.city');

    expect($row)->not->toBeNull()
        ->and($row['old']['display'])->toBe('Leeds')
        ->and($row['new']['display'])->toBe('York')
        ->and($row['is_nested'])->toBeTrue()
        ->and($row['group'])->toBe('meta');
});

it('keeps a scalar list as a single value rather than splitting it', function () {
    $row = rowFor(diffFor([
        'old' => ['roles' => ['editor']],
        'attributes' => ['roles' => ['editor', 'admin']],
    ]), 'roles');

    expect($row)->not->toBeNull()
        ->and($row['new']['display'])->toContain('admin');
});

it('sorts fields so the diff order is stable', function () {
    $result = diffFor([
        'old' => ['zulu' => 1, 'alpha' => 1],
        'attributes' => ['zulu' => 2, 'alpha' => 2],
    ]);

    expect(array_column($result['rows'], 'field'))->toBe(['alpha', 'zulu']);
});

it('separates non-diff properties into metadata', function () {
    $result = diffFor([
        'old' => ['status' => 'paid'],
        'attributes' => ['status' => 'refunded'],
        'ticket' => 'SEC-42',
    ]);

    expect(array_column($result['rows'], 'field'))->toBe(['status'])
        ->and(collect($result['metadata'])->firstWhere('field', 'ticket')['value']['display'])->toBe('SEC-42');
});

it('marks long values expandable and summarises them', function () {
    config()->set('filament-logger.diff.collapse_after', 20);

    $row = rowFor(diffFor([
        'old' => ['note' => str_repeat('a', 100)],
        'attributes' => ['note' => 'short'],
    ]), 'note');

    expect($row['old']['expandable'])->toBeTrue()
        ->and($row['old']['char_count'])->toBe(100)
        ->and($row['old']['summary'])->toContain('lines')
        ->and($row['new']['expandable'])->toBeFalse();
});

it('pretty prints embedded json when enabled', function () {
    config()->set('filament-logger.diff.pretty_print_json', true);

    $row = rowFor(diffFor([
        'old' => ['payload' => '{"a":1,"b":2}'],
        'attributes' => ['payload' => '{"a":9,"b":2}'],
    ]), 'payload');

    expect($row['old']['display'])->toContain("\n")
        ->and($row['old']['line_count'])->toBeGreaterThan(1);
});

it('leaves embedded json alone when pretty printing is disabled', function () {
    config()->set('filament-logger.diff.pretty_print_json', false);

    $row = rowFor(diffFor([
        'old' => ['payload' => '{"a":1,"b":2}'],
        'attributes' => ['payload' => '{"a":9}'],
    ]), 'payload');

    expect($row['old']['display'])->toBe('{"a":1,"b":2}')
        ->and($row['old']['line_count'])->toBe(1);
});

it('redacts sensitive values inside the diff', function () {
    $row = rowFor(diffFor([
        'old' => ['password' => 'old-secret'],
        'attributes' => ['password' => 'new-secret'],
    ]), 'password');

    expect($row['old']['display'])->toBe('[REDACTED]')
        ->and($row['new']['display'])->toBe('[REDACTED]');
});

it('handles an activity with no properties at all', function () {
    expect(diffFor([]))->toBe(['rows' => [], 'metadata' => []]);
});

it('lists changed fields before fields with the same value on both sides', function () {
    $result = diffFor([
        'old' => ['alpha' => 'same', 'zulu' => 1],
        'attributes' => ['alpha' => 'same', 'zulu' => 2],
    ]);

    expect(array_column($result['rows'], 'identical', 'field'))->toBe(['zulu' => false, 'alpha' => true]);
});

it('does not call a field identical when it is missing from one side', function () {
    $result = diffFor(['old' => [], 'attributes' => ['deleted_at' => null]]);

    expect(rowFor($result, 'deleted_at')['identical'])->toBeFalse();
});

it('does not call hidden or shortened values identical', function (string $field, string $old, string $new) {
    $row = rowFor(diffFor([
        'old' => ['meta' => [$field => $old]],
        'attributes' => ['meta' => [$field => $new]],
    ]), 'meta.'.$field);

    expect($row['old']['display'])->toBe($row['new']['display'])
        ->and($row['identical'])->toBeFalse();
})->with([
    'redacted' => ['password', 'old-secret', 'new-secret'],
    'anonymised ip' => ['ip_address', '203.0.113.7', '203.0.113.9'],
    'shortened user agent' => ['user_agent', str_repeat('a', 255).'1', str_repeat('a', 255).'2'],
    'redacted inside a longer value' => ['note', 'token [REDACTED]', 'token [REDACTED]'],
]);

it('orders numbered fields by number', function () {
    $items = fn (string $value): array => array_fill(0, 11, ['sku' => $value]);

    $fields = array_column(diffFor([
        'old' => ['items' => $items('a')],
        'attributes' => ['items' => $items('b')],
    ])['rows'], 'field');

    expect(array_slice($fields, 0, 3))->toBe(['items.0.sku', 'items.1.sku', 'items.2.sku'])
        ->and(end($fields))->toBe('items.10.sku');
});

it('limits the rows, keeping changed fields and counting the rest', function () {
    config()->set('filament-logger.diff.max_rows', 2);

    $result = diffFor([
        'old' => ['a' => 1, 'b' => 1, 'c' => 1, 'd' => 1],
        'attributes' => ['a' => 1, 'b' => 1, 'c' => 1, 'd' => 2],
    ]);

    expect(array_column($result['rows'], 'field'))->toBe(['d', 'a'])
        ->and($result['omitted'])->toBe(2);
});

it('marks and previews the lines that differ in a large payload', function () {
    $payload = array_fill_keys(array_map(fn (int $i): string => 'key_'.$i, range(1, 200)), 'same');

    $row = rowFor(diffFor([
        'old' => ['payload' => json_encode($payload)],
        'attributes' => ['payload' => json_encode([...$payload, 'key_150' => 'different'])],
    ]), 'payload');

    $changed = array_values(array_filter(array_merge(...array_column($row['new']['blocks'], 'lines')), fn (array $line): bool => $line['changed']));

    expect($changed)->toHaveCount(1)
        ->and($changed[0]['text'])->toContain('"key_150": "different"')
        ->and($row['new']['summary'])->toStartWith('"key_150": "different"')
        ->and($row['old']['summary'])->toStartWith('"key_150": "same"');
});

it('shows the differing lines and folds identical fields away on the detail page', function () {
    $html = renderDiff(diffFor([
        'old' => ['name' => 'same', 'payload' => '{"a":1,"b":"<b>x</b>"}'],
        'attributes' => ['name' => 'same', 'payload' => '{"a":2,"b":"<b>x</b>"}'],
    ]));

    expect(substr_count($html, 'fi-in-activity-diff-line fi-in-activity-diff-line-changed'))->toBe(2)
        ->and($html)->not->toContain('<b>x</b>')
        ->and($html)->toContain('Same value on both sides: 1')
        ->and($html)->not->toContain('Fields not shown');
});

it('says how many fields were left out', function () {
    config()->set('filament-logger.diff.max_rows', 1);

    expect(renderDiff(diffFor(['old' => ['a' => 1, 'b' => 1], 'attributes' => ['a' => 2, 'b' => 2]])))
        ->toContain('Fields not shown: 1');
});
