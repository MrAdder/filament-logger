<?php

namespace MrAdder\FilamentLogger\Support;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Builder;

/**
 * A serializable description of the filters applied to an activity export.
 *
 * A queued export cannot carry an Eloquent builder through the queue, so the
 * table's filter state is reduced to plain data here and rebuilt inside the
 * job. Keeping the query construction in one place is also what stops the
 * queued and direct export paths from drifting apart.
 *
 * @implements Arrayable<string, mixed>
 */
final class ActivityExportCriteria implements Arrayable
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function __construct(
        public readonly array $filters = [],
    ) {}

    /**
     * Reduce Filament's table filter state to the subset this package defines.
     *
     * @param  array<string, mixed>  $tableFilters
     */
    public static function fromTableFilters(array $tableFilters): self
    {
        $filters = [];

        $map = [
            'search' => ['query', 'search'],
            'log_name' => ['value', 'log_name'],
            'subject_type' => ['value', 'subject_type'],
            'risk' => ['risk', 'risk'],
            'created_at' => ['logged_at', 'logged_at'],
            'properties->old' => ['old', 'old'],
            'properties->attributes' => ['new', 'new'],
        ];

        foreach ($map as $filter => [$field, $target]) {
            $value = data_get($tableFilters, "{$filter}.{$field}");

            if (filled($value)) {
                $filters[$target] = $value;
            }
        }

        $preset = data_get($tableFilters, 'created_at.preset');

        if (filled($preset)) {
            $filters['date_preset'] = $preset;
        }

        return new self($filters);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(array_filter($data, static fn (mixed $value): bool => filled($value)));
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function apply(Builder $query): Builder
    {
        foreach ($this->filters as $key => $value) {
            match ($key) {
                'search' => self::applySearch($query, (string) $value),
                'log_name' => $query->where('log_name', $value),
                'subject_type' => $query->where('subject_type', $value),
                'risk' => $query->where('properties->risk', $value),
                'logged_at' => $query->whereDate('created_at', $value),
                'old' => ActivityChanges::whereJsonPathLike($query, 'properties->old', (string) $value),
                'new' => ActivityChanges::whereJsonPathLike($query, 'properties->attributes', (string) $value),
                'date_preset' => ActivityDatePreset::apply($query, (string) $value),
                'preset' => $this->applyExportPreset($query, (string) $value),
                default => null,
            };
        }

        return $query;
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     */
    protected function applyExportPreset(Builder $query, string $key): void
    {
        $preset = ActivityExportPresetManager::saved()[$key] ?? null;

        if (is_array($preset)) {
            ActivityExportPresetManager::apply($query, $preset);
        }
    }

    /**
     * The broad search used by the activity table filter.
     *
     * Shared so the queued export, the direct export, and the table itself all
     * interpret a search term the same way.
     *
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public static function applySearch(Builder $query, string $search): Builder
    {
        if (! filled($search)) {
            return $query;
        }

        return $query->where(function (Builder $nested) use ($search): void {
            ActivityTextSearch::where($nested, 'description', $search);
            ActivityTextSearch::where($nested, 'subject_type', $search, 'or');
            ActivityCausers::orWhereNameContains($nested, $search);

            // A LIKE over the JSON properties column can never use an index, so
            // it is opt-out for large activity tables.
            if (! config('filament-logger.search.include_properties', true)) {
                return;
            }

            // Matching a value the viewer sees as redacted would reveal it, one
            // guess at a time. Tags are always shown, so they stay searchable.
            if (! ActivityViewerPrivacy::canSearchSensitiveData()) {
                if (! LogDataSanitizer::redactsKey('tags')) {
                    // The first condition is implied by the second, and lets
                    // Postgres use the optional search index.
                    $nested->orWhere(function (Builder $tags) use ($search): void {
                        ActivityTextSearch::whereJson($tags, 'properties', $search);
                        ActivityTextSearch::whereJson($tags, 'properties->tags', $search);
                    });
                }

                return;
            }

            ActivityTextSearch::whereJson($nested, 'properties', $search, 'or');

            // spatie/laravel-activitylog v5 keeps the old and new values of
            // a change in their own column, so search that one as well.
            if (ActivitylogCompat::usesAttributeChanges()) {
                ActivityTextSearch::whereJson($nested, 'attribute_changes', $search, 'or');
            }
        });
    }

    public function isEmpty(): bool
    {
        return $this->filters === [];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->filters;
    }
}
