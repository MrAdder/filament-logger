<?php

namespace MrAdder\FilamentLogger\Support;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\Relation;
use ReflectionProperty;

/**
 * Reads the causer relation without assuming its class still exists.
 *
 * An audit log outlives the code that wrote it. Eloquent instantiates every
 * causer type it finds, so a single entry from a model that has since been
 * renamed or removed would otherwise take down the table, search, and exports.
 */
final class ActivityCausers
{
    /**
     * The eager load to pass to `with()`. Causers whose class is gone are left
     * as null; their type and id are still on the activity itself.
     *
     * @return array<string, Closure>
     */
    public static function eagerLoad(): array
    {
        return ['causer' => self::forgetMissingTypes(...)];
    }

    /**
     * Match activities by the name of whoever caused them.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     */
    public static function orWhereNameContains(Builder $query, string $term): void
    {
        $types = $query->getModel()->newModelQuery()
            ->distinct()
            ->whereNotNull('causer_type')
            ->pluck('causer_type')
            ->filter(static fn (mixed $type): bool => self::typeExists((string) $type))
            ->values()
            ->all();

        if ($types === []) {
            return;
        }

        $query->orWhereHasMorph('causer', $types, function (Builder $causer) use ($term): void {
            ActivityTextSearch::where($causer, 'name', $term);
        });
    }

    /**
     * Stop a record that was loaded without the eager load above, such as one
     * Livewire restored between requests, from resolving a missing class.
     */
    public static function guard(Model $activity): void
    {
        $type = $activity->getAttribute('causer_type');

        if (filled($type) && ! self::typeExists((string) $type)) {
            $activity->setRelation('causer', null);
        }
    }

    protected static function typeExists(string $type): bool
    {
        return is_a(Relation::getMorphedModel($type) ?? $type, Model::class, true);
    }

    /**
     * Eloquent has no hook for skipping a morph type. The constraint callback
     * runs after the types are collected and before any of them is resolved,
     * so this is the one point where they can be dropped.
     *
     * @param  Relation<Model, Model, mixed>  $relation
     */
    protected static function forgetMissingTypes(Relation $relation): void
    {
        if (! $relation instanceof MorphTo) {
            return;
        }

        (new ReflectionProperty(MorphTo::class, 'dictionary'))->setValue($relation, array_filter(
            $relation->getDictionary(),
            static fn (int|string $type): bool => self::typeExists((string) $type),
            ARRAY_FILTER_USE_KEY,
        ));
    }
}
