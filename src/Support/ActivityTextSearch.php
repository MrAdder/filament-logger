<?php

namespace MrAdder\FilamentLogger\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Grammars\PostgresGrammar;

/**
 * Case-insensitive "contains" conditions that take the search term literally.
 *
 * Class names are full of backslashes, which MySQL and Postgres read as the
 * LIKE escape character and SQLite does not. Naming another escape character
 * makes every driver treat them, and `%` and `_`, as ordinary text.
 */
final class ActivityTextSearch
{
    protected const ESCAPE = '!';

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public static function where(Builder $query, string $column, string $term, string $boolean = 'and'): Builder
    {
        $grammar = $query->getQuery()->getGrammar();
        $wrapped = $grammar->wrap($column);

        $comparison = $grammar instanceof PostgresGrammar
            ? "({$wrapped})::text ilike"
            : "{$wrapped} like";

        $needle = str_replace(
            [self::ESCAPE, '%', '_'],
            [self::ESCAPE.self::ESCAPE, self::ESCAPE.'%', self::ESCAPE.'_'],
            $term,
        );

        return $query->whereRaw("{$comparison} ? escape '".self::ESCAPE."'", ["%{$needle}%"], $boolean);
    }

    /**
     * Match against encoded JSON, where each backslash is stored as two.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public static function whereJson(Builder $query, string $column, string $term, string $boolean = 'and'): Builder
    {
        return self::where($query, $column, str_replace('\\', '\\\\', $term), $boolean);
    }
}
