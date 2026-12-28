<?php

namespace MrAdder\FilamentLogger\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Reads an export page by page, continuing each page from the last row read.
 *
 * Offset pages make the database walk past every earlier row again, so each one
 * is slower than the one before. Continuing from a row costs the same at any
 * depth.
 */
final class ActivityExportPages
{
    /**
     * @param  Builder<Model>  $query
     * @param  string|null  $dateColumn  Null when the rows are ordered by key alone.
     */
    protected function __construct(
        protected Builder $query,
        protected int $size,
        protected ?string $dateColumn,
        protected string $dateDirection,
        protected string $keyDirection,
    ) {}

    /**
     * Null when the query is ordered in a way this cannot continue from, such
     * as by a column that has no index to continue along.
     *
     * @param  Builder<Model>  $query
     */
    public static function for(Builder $query, int $size): ?self
    {
        $base = $query->getQuery();
        $model = $query->getModel();
        $selected = $base->columns ?? ['*'];

        if ($base->limit !== null || $base->offset !== null || $base->groups || $base->unions || $base->joins || $base->distinct
            || array_intersect(['*', $model->qualifyColumn('*')], array_filter($selected, is_string(...))) === []) {
            return null;
        }

        $orders = array_values($base->orders ?? []);
        $dated = self::isColumn($orders[0] ?? [], $model, $model->getCreatedAtColumn());
        $keyOrder = $orders[$dated ? 1 : 0] ?? [];

        if (! self::isColumn($keyOrder, $model, $model->getKeyName())) {
            return null;
        }

        return new self(
            query: $query,
            size: $size,
            dateColumn: $dated ? $model->getCreatedAtColumn() : null,
            dateDirection: $dated ? $orders[0]['direction'] : 'asc',
            keyDirection: $keyOrder['direction'],
        );
    }

    /**
     * @param  callable(Collection<int, Model>): void  $callback
     */
    public function each(callable $callback): void
    {
        if ($this->dateColumn === null) {
            $this->read($this->query, false, $callback);

            return;
        }

        $column = $this->query->getModel()->qualifyColumn($this->dateColumn);
        $undated = fn () => $this->read((clone $this->query)->whereNull($column), false, $callback);
        $dated = fn () => $this->read((clone $this->query)->whereNotNull($column), true, $callback);

        // A comparison never matches a missing date, so those rows are read on
        // their own, at the end the database would have sorted them to.
        $treatsNullAsHighest = $this->query->getModel()->getConnection()->getDriverName() === 'pgsql';
        $undatedFirst = $treatsNullAsHighest === ($this->dateDirection === 'desc');

        foreach ($undatedFirst ? [$undated, $dated] : [$dated, $undated] as $read) {
            $read();
        }
    }

    /**
     * The rows that follow the given one.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public function after(Builder $query, Model $last, bool $dated): Builder
    {
        $query = clone $query;
        $model = $query->getModel();
        $key = $model->getQualifiedKeyName();
        $keyOperator = $this->keyDirection === 'desc' ? '<' : '>';

        if (! $dated || $this->dateColumn === null) {
            return $query->where($key, $keyOperator, $last->getKey());
        }

        $column = $model->qualifyColumn($this->dateColumn);
        $operator = $this->dateDirection === 'desc' ? '<' : '>';

        $date = $last->getRawOriginal($this->dateColumn);

        return $query
            // Implied by the condition below, but Postgres needs it spelled out
            // to start from this point in the index.
            ->where($column, $operator.'=', $date)
            ->where(fn (Builder $query) => $query
                ->where($column, $operator, $date)
                ->orWhere(fn (Builder $query) => $query
                    ->where($column, '=', $date)
                    ->where($key, $keyOperator, $last->getKey())));
    }

    /**
     * @param  Builder<Model>  $query
     * @param  callable(Collection<int, Model>): void  $callback
     */
    protected function read(Builder $query, bool $dated, callable $callback): void
    {
        $from = clone $query;
        $skip = 0;

        while (true) {
            $page = (clone $from)->limit($this->size);
            $rows = ($skip > 0 ? $page->offset($skip) : $page)->get();

            if ($rows->isEmpty()) {
                return;
            }

            $callback($rows);

            if ($rows->count() < $this->size) {
                return;
            }

            /** @var Model $last */
            $last = $rows->last();

            // Close to a clock change, count on from the last row before it.
            if ($dated && $this->isNearClockChange($last)) {
                $skip += $this->size;
            } else {
                $from = $this->after($query, $last, $dated);
                $skip = 0;
            }
        }
    }

    /**
     * MySQL sorts timestamps in UTC but compares them in local time. In the
     * hour a clock change repeats the two disagree, and continuing from a date
     * there would lose rows.
     */
    protected function isNearClockChange(Model $row): bool
    {
        $connection = $row->getConnection();

        if (! in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)) {
            return false;
        }

        $date = $row->getRawOriginal($this->dateColumn);

        // Six hours around the row span six hours on the clock unless it moved.
        $seconds = $connection->scalar(
            'select timestampdiff(second, from_unixtime(unix_timestamp(?) - 10800), from_unixtime(unix_timestamp(?) + 10800))',
            [$date, $date],
        );

        return $seconds === null || (int) $seconds !== 21600;
    }

    /**
     * @param  array<string, mixed>  $order
     */
    protected static function isColumn(array $order, Model $model, ?string $column): bool
    {
        return $column !== null
            && isset($order['direction'])
            && in_array($order['column'] ?? null, [$column, $model->qualifyColumn($column)], true);
    }
}
