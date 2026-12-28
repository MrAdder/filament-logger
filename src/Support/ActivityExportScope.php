<?php

namespace MrAdder\FilamentLogger\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Carries the exact set of rows a user was looking at through the queue.
 *
 * The table query depends on state a queue worker does not have: the active
 * tab, the current tenant, the signed-in user, and any filters the application
 * registered itself. Compiling it while that state exists, instead of
 * rebuilding it in the worker, is what stops a queued export from containing
 * rows the user could not see.
 */
final class ActivityExportScope
{
    /**
     * @param  Builder<Model>  $query
     * @return array{sql: string, bindings: array<int, mixed>}
     */
    public static function capture(Builder $query): array
    {
        // toBase() applies the global scopes, tenancy included.
        $base = (clone $query)
            ->reorder()
            ->toBase()
            ->select($query->getModel()->getQualifiedKeyName());

        return [
            'sql' => $base->toSql(),
            // Dates become plain strings, so the payload stays serializable.
            'bindings' => array_values($base->getConnection()->prepareBindings($base->getBindings())),
        ];
    }

    /**
     * @param  Builder<Model>  $query
     * @param  array{sql: string, bindings: array<int, mixed>}  $scope
     * @return Builder<Model>
     */
    public static function apply(Builder $query, array $scope): Builder
    {
        $key = $query->getQuery()->getGrammar()->wrap($query->getModel()->getQualifiedKeyName());

        // The captured SQL already contains the global scopes. Applying them
        // again would evaluate them against the worker's state.
        return $query
            ->withoutGlobalScopes()
            ->whereRaw("{$key} in ({$scope['sql']})", $scope['bindings']);
    }
}
