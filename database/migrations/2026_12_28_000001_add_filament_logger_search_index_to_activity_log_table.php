<?php

use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MrAdder\FilamentLogger\Support\ActivitylogCompat;

/**
 * Optional index for the activity search on PostgreSQL.
 *
 * The search looks for text anywhere in a value, which an ordinary index
 * cannot help with. A trigram index can, and the search needs no changes to
 * use it. Other databases have no equivalent, so this does nothing there.
 */
return new class extends Migration
{
    protected const INDEX = 'activity_log_search_index';

    /**
     * An index can only be built without blocking writes outside a transaction.
     *
     * @var bool
     */
    public $withinTransaction = false;

    public function up(): void
    {
        $connection = $this->connection();
        $schema = $connection->getSchemaBuilder();
        $table = $this->model()->getTable();

        if ($connection->getDriverName() !== 'pgsql' || ! $schema->hasTable($table)) {
            return;
        }

        $columns = ['description', 'subject_type'];

        if (config('filament-logger.search.include_properties', true)) {
            $columns[] = 'properties';

            if ($schema->hasColumn($table, 'attribute_changes')) {
                $columns[] = 'attribute_changes';
            }
        }

        $grammar = $connection->getQueryGrammar();

        $connection->statement('create extension if not exists pg_trgm');

        // An interrupted build leaves an unusable index behind.
        $this->down();

        $connection->statement(sprintf(
            'create index concurrently %s on %s using gin (%s)',
            $grammar->wrap(self::INDEX),
            $grammar->wrapTable($table),
            implode(', ', array_map(
                // The same expression the search compares.
                fn (string $column): string => "(({$grammar->wrap($column)})::text) gin_trgm_ops",
                $columns,
            )),
        ));
    }

    public function down(): void
    {
        $connection = $this->connection();

        // The extension stays, because something else may be using it.
        if ($connection->getDriverName() === 'pgsql') {
            $connection->statement('drop index concurrently if exists '.$connection->getQueryGrammar()->wrap(self::INDEX));
        }
    }

    protected function connection(): Connection
    {
        /** @var Connection */
        return Schema::connection($this->model()->getConnectionName())->getConnection();
    }

    protected function model(): Model
    {
        return new (ActivitylogCompat::activityModel());
    }
};
