<?php

namespace MrAdder\FilamentLogger\Support;

/**
 * Marks which lines of two multi-line values differ.
 */
final class ActivityLineDiff
{
    /**
     * The comparison below needs memory for every pair of lines. Beyond this
     * many pairs the whole differing block is marked instead.
     */
    protected const MAX_PAIRS = 250_000;

    /** Lines kept visible on each side of a change. */
    protected const CONTEXT = 3;

    /** Hiding fewer lines than this is not worth an extra click. */
    protected const MIN_FOLD = 5;

    /**
     * @return array{old: array<int, array{text: string, changed: bool}>, new: array<int, array{text: string, changed: bool}>}
     */
    public static function compare(string $old, string $new): array
    {
        // A trailing comma in JSON only says whether another entry follows, so
        // adding an entry should not mark the one before it. In any other text
        // a comma is part of the value.
        $ignored = self::isJson($old) && self::isJson($new) ? ',' : '';
        $old = explode("\n", $old);
        $new = explode("\n", $new);
        $oldKeys = self::comparable($old, $ignored);
        $newKeys = self::comparable($new, $ignored);
        $shared = min(count($old), count($new));

        $start = 0;

        while ($start < $shared && $oldKeys[$start] === $newKeys[$start]) {
            $start++;
        }

        $end = 0;

        while ($end < $shared - $start && $oldKeys[count($old) - 1 - $end] === $newKeys[count($new) - 1 - $end]) {
            $end++;
        }

        [$keptOld, $keptNew] = self::commonLines(
            array_slice($oldKeys, $start, count($old) - $start - $end),
            array_slice($newKeys, $start, count($new) - $start - $end),
        );

        return [
            'old' => self::mark($old, $start, $end, $keptOld),
            'new' => self::mark($new, $start, $end, $keptNew),
        ];
    }

    /**
     * Splits lines into blocks, folding the ones far from any change.
     *
     * @param  array<int, array{text: string, changed: bool}>  $lines
     * @return array<int, array{folded: bool, lines: array<int, array{text: string, changed: bool}>}>
     */
    public static function fold(array $lines): array
    {
        $visible = [];

        foreach ($lines as $index => $line) {
            if ($line['changed']) {
                for ($near = $index - self::CONTEXT; $near <= $index + self::CONTEXT; $near++) {
                    $visible[$near] = true;
                }
            }
        }

        // Without a change there is nothing to draw attention to.
        if ($visible === []) {
            return [['folded' => false, 'lines' => $lines]];
        }

        $blocks = [];

        foreach ($lines as $index => $line) {
            $folded = ! isset($visible[$index]);
            $last = array_key_last($blocks);

            if ($last === null || $blocks[$last]['folded'] !== $folded) {
                $blocks[] = ['folded' => $folded, 'lines' => [$line]];
            } else {
                $blocks[$last]['lines'][] = $line;
            }
        }

        return array_map(fn (array $block): array => [
            'folded' => $block['folded'] && count($block['lines']) >= self::MIN_FOLD,
            'lines' => $block['lines'],
        ], $blocks);
    }

    protected static function isJson(string $value): bool
    {
        return is_array(json_decode($value, true));
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, string>
     */
    protected static function comparable(array $lines, string $ignored): array
    {
        return $ignored === ''
            ? $lines
            : array_map(fn (string $line): string => rtrim($line, $ignored), $lines);
    }

    /**
     * The positions of the longest run of lines both blocks share, in order.
     *
     * @param  array<int, string>  $old
     * @param  array<int, string>  $new
     * @return array{0: array<int, true>, 1: array<int, true>}
     */
    protected static function commonLines(array $old, array $new): array
    {
        $oldCount = count($old);
        $newCount = count($new);

        if ($oldCount === 0 || $newCount === 0 || $oldCount * $newCount > self::MAX_PAIRS) {
            return [[], []];
        }

        $lengths = array_fill(0, $oldCount + 1, array_fill(0, $newCount + 1, 0));

        for ($i = $oldCount - 1; $i >= 0; $i--) {
            for ($j = $newCount - 1; $j >= 0; $j--) {
                $lengths[$i][$j] = $old[$i] === $new[$j]
                    ? $lengths[$i + 1][$j + 1] + 1
                    : max($lengths[$i + 1][$j], $lengths[$i][$j + 1]);
            }
        }

        $keptOld = [];
        $keptNew = [];
        $i = 0;
        $j = 0;

        while ($i < $oldCount && $j < $newCount) {
            if ($old[$i] === $new[$j]) {
                $keptOld[$i++] = true;
                $keptNew[$j++] = true;
            } elseif ($lengths[$i + 1][$j] >= $lengths[$i][$j + 1]) {
                $i++;
            } else {
                $j++;
            }
        }

        return [$keptOld, $keptNew];
    }

    /**
     * @param  array<int, string>  $lines
     * @param  array<int, true>  $kept
     * @return array<int, array{text: string, changed: bool}>
     */
    protected static function mark(array $lines, int $start, int $end, array $kept): array
    {
        $last = count($lines) - $end;
        $marked = [];

        foreach ($lines as $index => $line) {
            $marked[] = [
                'text' => rtrim($line, "\r"),
                'changed' => $index >= $start && $index < $last && ! isset($kept[$index - $start]),
            ];
        }

        return $marked;
    }
}
