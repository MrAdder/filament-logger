<?php

namespace MrAdder\FilamentLogger\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class ActivityChangesFormatter
{
    /**
     * Rows holding the same value on both sides have `identical` set. When
     * there are more rows than `diff.max_rows`, `omitted` counts the rest.
     *
     * @return array{rows: array<int, array<string, mixed>>, metadata: array<int, array<string, mixed>>, omitted?: int}
     */
    public static function for(?Activity $activity): array
    {
        if (! $activity instanceof Activity) {
            return [
                'rows' => [],
                'metadata' => [],
            ];
        }

        $properties = ActivityViewerPrivacy::sanitizeProperties(ActivityChanges::properties($activity), $activity);
        $old = self::flattenSection(self::normalizeSection($properties['old'] ?? []));
        $attributes = self::flattenSection(self::normalizeSection($properties['attributes'] ?? []));
        $metadata = self::flattenSection(self::normalizeSection(collect($properties)->except(['old', 'attributes'])->all()));
        $keys = collect(array_keys($old))
            ->merge(array_keys($attributes))
            ->unique()
            ->sort(SORT_NATURAL)
            ->values();

        // Changed rows go first so that the limit drops identical ones before
        // anything a reviewer needs to see.
        [$identical, $changed] = $keys->partition(fn (string $key): bool => self::isIdentical($key, $old, $attributes));
        $limit = max((int) config('filament-logger.diff.max_rows', 500), 1);
        $shown = $changed->merge($identical)->take($limit);
        $identical = $identical->flip();

        $result = [
            'rows' => $shown
                ->map(fn (string $key): array => self::formatRow($key, $old, $attributes, $identical->has($key)))
                ->values()
                ->all(),
            'metadata' => collect($metadata)
                ->map(fn (mixed $value, string $key): array => [
                    'field' => $key,
                    'group' => self::groupFromPath($key),
                    'is_nested' => str_contains($key, '.'),
                    'value' => self::formatValue($value, true),
                ])
                ->values()
                ->all(),
        ];

        if ($keys->count() > $limit) {
            $result['omitted'] = $keys->count() - $limit;
        }

        return $result;
    }

    /**
     * Redacted and anonymised values can look the same when the originals were
     * not, so those are never reported as identical.
     *
     * @param  array<string, mixed>  $old
     * @param  array<string, mixed>  $new
     */
    protected static function isIdentical(string $key, array $old, array $new): bool
    {
        return array_key_exists($key, $old)
            && array_key_exists($key, $new)
            && $old[$key] === $new[$key]
            && ! LogDataSanitizer::mayLoseDetail(Str::afterLast($key, '.'))
            && ! self::containsPlaceholder($old[$key]);
    }

    protected static function containsPlaceholder(mixed $value): bool
    {
        $placeholder = config('filament-logger.redacted_placeholder', '[REDACTED]');

        if ($value === $placeholder) {
            return true;
        }

        return is_string($placeholder)
            && $placeholder !== ''
            && str_contains(self::stringify($value), $placeholder);
    }

    /**
     * @param  array<string, mixed>  $old
     * @param  array<string, mixed>  $new
     * @return array<string, mixed>
     */
    protected static function formatRow(string $key, array $old, array $new, bool $identical): array
    {
        $row = [
            'field' => $key,
            'group' => self::groupFromPath($key),
            'is_nested' => str_contains($key, '.'),
            'identical' => $identical,
            'old' => self::formatValue($old[$key] ?? null, array_key_exists($key, $old)),
            'new' => self::formatValue($new[$key] ?? null, array_key_exists($key, $new)),
        ];

        if ($identical || $row['old']['empty'] || $row['new']['empty'] || max($row['old']['line_count'], $row['new']['line_count']) === 1) {
            return $row;
        }

        foreach (ActivityLineDiff::compare($row['old']['display'], $row['new']['display']) as $side => $lines) {
            if (! $row[$side]['expandable']) {
                continue;
            }

            $row[$side]['blocks'] = ActivityLineDiff::fold($lines);
            $changedLines = implode(' ', array_column(array_filter($lines, fn (array $line): bool => $line['changed']), 'text'));

            // Large payloads usually start the same way on both sides, so
            // preview what differs rather than the opening lines.
            if (trim($changedLines) !== '') {
                $row[$side]['summary'] = self::summarize($changedLines, $row[$side]['line_count']);
            }
        }

        return $row;
    }

    /**
     * @return array<string, mixed>
     */
    protected static function normalizeSection(mixed $section): array
    {
        if ($section instanceof Collection) {
            $section = $section->toArray();
        }

        return is_array($section) ? $section : [];
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    protected static function flattenSection(array $section, string $prefix = ''): array
    {
        $flattened = [];

        foreach ($section as $key => $value) {
            self::flattenEntry($flattened, $prefix, (string) $key, $value);
        }

        return $flattened;
    }

    /**
     * @param  array<string, mixed>  $flattened
     */
    protected static function flattenEntry(array &$flattened, string $prefix, string $key, mixed $value): void
    {
        $path = $prefix === '' ? $key : $prefix.'.'.$key;
        $value = self::normalizeFlattenValue($value);

        if (! is_array($value) || $value === [] || self::shouldKeepListAsValue($value)) {
            $flattened[$path] = $value;

            return;
        }

        self::appendNestedValues($flattened, $path, $value);
    }

    protected static function normalizeFlattenValue(mixed $value): mixed
    {
        if ($value instanceof Collection) {
            return $value->toArray();
        }

        return $value;
    }

    /**
     * @param  array<int|string, mixed>  $value
     */
    protected static function shouldKeepListAsValue(array $value): bool
    {
        if (! Arr::isList($value)) {
            return false;
        }

        return ! collect($value)->contains(fn (mixed $item): bool => is_array($item) || $item instanceof Collection);
    }

    /**
     * @param  array<string, mixed>  $flattened
     * @param  array<int|string, mixed>  $value
     */
    protected static function appendNestedValues(array &$flattened, string $path, array $value): void
    {
        $nested = self::flattenSection($value, $path);

        if ($nested === []) {
            $flattened[$path] = $value;

            return;
        }

        foreach ($nested as $nestedPath => $nestedValue) {
            $flattened[$nestedPath] = $nestedValue;
        }
    }

    protected static function groupFromPath(string $path): string
    {
        return Str::before($path, '.');
    }

    /**
     * @return array{display: string, summary: string, expandable: bool, empty: bool, line_count: int, char_count: int}
     */
    protected static function formatValue(mixed $value, bool $hasValue): array
    {
        if (! $hasValue) {
            return [
                'display' => '-',
                'summary' => '-',
                'expandable' => false,
                'empty' => true,
                'line_count' => 1,
                'char_count' => 1,
            ];
        }

        if ($value === null) {
            return [
                'display' => 'null',
                'summary' => 'null',
                'expandable' => false,
                'empty' => false,
                'line_count' => 1,
                'char_count' => 4,
            ];
        }

        $display = self::stringify($value);

        // Count "\n" rather than PHP_EOL: the value being rendered comes from
        // the database or from JSON_PRETTY_PRINT, both of which use "\n" no
        // matter what the host OS uses. On Windows PHP_EOL is "\r\n", which
        // made every multi-line value report a single line and never expand.
        // Counting "\n" also handles "\r\n" content correctly.
        $lineCount = substr_count($display, "\n") + 1;
        $charCount = mb_strlen($display);
        $collapseAfter = (int) config('filament-logger.diff.collapse_after', 120);
        $expandable = $lineCount > 1 || ($charCount > $collapseAfter);
        $summary = $expandable ? self::summarize($display, $lineCount) : self::preview($display);

        return [
            'display' => $display,
            'summary' => $summary,
            'expandable' => $expandable,
            'empty' => false,
            'line_count' => $lineCount,
            'char_count' => $charCount,
        ];
    }

    protected static function summarize(string $text, int $lineCount): string
    {
        return self::preview($text).' · '.$lineCount.' lines';
    }

    protected static function preview(string $text): string
    {
        return Str::of(str_replace(["\r\n", "\r", "\n"], ' ', $text))
            ->squish()
            ->limit((int) config('filament-logger.diff.collapse_after', 120))
            ->toString();
    }

    protected static function stringify(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_scalar($value)) {
            $stringValue = (string) $value;
            $prettyPrinted = $stringValue;

            if (config('filament-logger.diff.pretty_print_json', true)) {
                $decoded = json_decode($stringValue, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $prettyPrinted = self::encodeJson($decoded);
                }
            }

            return $prettyPrinted;
        }

        return self::encodeJson($value);
    }

    protected static function encodeJson(mixed $value): string
    {
        $encoded = json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return is_string($encoded) ? $encoded : '[unprintable value]';
    }
}
