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
    /** Above this many matching people, let the database join them instead. */
    protected const MAX_IDS = 1000;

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
        $relation = $query->getRelation('causer');

        if (! $relation instanceof MorphTo) {
            return;
        }

        foreach (self::types($query->getModel()) as $type) {
            $class = Relation::getMorphedModel($type) ?? $type;
            /** @var Model $causer */
            $causer = new $class;
            $key = $relation->getOwnerKeyName() ?: $causer->getKeyName();

            // Looking the people up first means the database compares an
            // indexed id, rather than checking a name for every activity.
            $ids = ActivityTextSearch::where($causer->newQuery(), 'name', $term)
                ->limit(self::MAX_IDS + 1)
                ->pluck($causer->qualifyColumn($key));

            if ($ids->count() > self::MAX_IDS) {
                $query->orWhereHasMorph('causer', [$type], function (Builder $causer) use ($term): void {
                    ActivityTextSearch::where($causer, 'name', $term);
                });
            } elseif ($ids->isNotEmpty()) {
                $query->orWhere(fn (Builder $query) => $query
                    ->where($query->qualifyColumn($relation->getMorphType()), $causer->getMorphClass())
                    // The column may hold text, for applications using UUIDs.
                    ->whereIn($query->qualifyColumn($relation->getForeignKeyName()), $ids->map(strval(...))->all()));
            }
        }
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

    /**
     * The causer types in use whose class still exists. Each step jumps to the
     * next type in the index, where a distinct query can read every activity.
     *
     * @return array<int, string>
     */
    protected static function types(Model $activity): array
    {
        $types = [];
        $type = null;

        do {
            $type = $activity->newModelQuery()
                ->when($type !== null, static fn (Builder $query) => $query->where('causer_type', '>', $type))
                ->min('causer_type');

            if ($type !== null && self::typeExists((string) $type)) {
                $types[] = (string) $type;
            }
        } while ($type !== null);

        return $types;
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
