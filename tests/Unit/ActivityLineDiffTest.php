<?php

use MrAdder\FilamentLogger\Support\ActivityLineDiff;

/**
 * @return array{0: array<int, int>, 1: array<int, int>}
 */
function changedLineNumbers(string $old, string $new): array
{
    $diff = ActivityLineDiff::compare($old, $new);
    $numbers = fn (array $lines): array => array_keys(array_filter($lines, fn (array $line): bool => $line['changed']));

    return [$numbers($diff['old']), $numbers($diff['new'])];
}

it('marks only the lines that differ', function (string $old, string $new, array $expected) {
    expect(changedLineNumbers($old, $new))->toBe($expected);
})->with([
    'same' => ["a\nb", "a\nb", [[], []]],
    'replaced' => ["a\nb\nc", "a\nx\nc", [[1], [1]]],
    'added' => ["a\nc", "a\nb\nc", [[], [1]]],
    'removed' => ["a\nb\nc", "a\nc", [[1], []]],
    'two separate changes' => ["a\nb\nc\nd\ne", "x\nb\nc\nd\ny", [[0, 4], [0, 4]]],
    'repeated lines' => ["a\na", "a\na\na", [[], [2]]],
    'nothing shared' => ['a', "b\nc", [[0], [0, 1]]],
    'entry added to json' => ["{\n\"a\": 1\n}", "{\n\"a\": 1,\n\"b\": 2\n}", [[], [2]]],
    'comma in plain text' => ["a\nb", "a,\nb", [[0], [0]]],
    'line ending' => ["a\r\nb", "a\nb", [[0], [0]]],
]);

it('keeps every line and its text', function () {
    $diff = ActivityLineDiff::compare("a\r\nb,", "a\nc");

    expect(array_column($diff['old'], 'text'))->toBe(['a', 'b,'])
        ->and(array_column($diff['new'], 'text'))->toBe(['a', 'c']);
});

it('marks the whole differing block when it is too large to compare', function () {
    $block = fn (string $prefix): string => implode("\n", array_map(fn (int $i): string => $i === 500 ? 'shared' : $prefix.$i, range(1, 1000)));

    [$old, $new] = changedLineNumbers("start\n".$block('a')."\nend", "start\n".$block('b')."\nend");

    expect($old)->toBe(range(1, 1000))
        ->and($new)->toBe(range(1, 1000));
});

it('folds long runs of matching lines but never a changed one', function () {
    $old = array_map(fn (int $i): string => 'line '.$i, range(1, 40));
    $new = [...$old];
    $new[20] = 'changed';

    $blocks = ActivityLineDiff::fold(ActivityLineDiff::compare(implode("\n", $old), implode("\n", $new))['new']);

    expect(array_map(fn (array $block): array => [$block['folded'], count($block['lines'])], $blocks))
        ->toBe([[true, 17], [false, 7], [true, 16]])
        ->and(array_column($blocks[1]['lines'], 'changed'))->toBe([false, false, false, true, false, false, false])
        ->and(array_column(array_merge(...array_column($blocks, 'lines')), 'text'))->toBe($new);
});

it('does not fold short runs or a value without changes', function () {
    $diff = ActivityLineDiff::compare("a\nb\nc\nd\ne", "x\nb\nc\nd\ne");

    expect(array_column(ActivityLineDiff::fold($diff['new']), 'folded'))->toBe([false, false])
        ->and(ActivityLineDiff::fold(ActivityLineDiff::compare("a\nb", "a\nb")['new']))->toHaveCount(1);
});
