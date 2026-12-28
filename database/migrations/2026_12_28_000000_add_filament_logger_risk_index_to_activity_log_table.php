<?php

use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\MySqlConnection;
use Illuminate\Support\Facades\Schema;
use MrAdder\FilamentLogger\Support\ActivitylogCompat;

/**
 * Optional index for filtering the activity log by risk.
 *
 * The risk level lives inside the `properties` JSON, so filtering by it reads
 * every row. This indexes the same expression the package's queries compile
 * to, which lets the database use it without a new column.
 */
return new class extends Migration
{
    protected const INDEX = 'activity_log_risk_created_at_index';

    public function up(): void
    {
        $connection = $this->connection();
        $table = $this->tableName();

        $schema = $connection->getSchemaBuilder();

        if (! $schema->hasTable($table) || $schema->hasIndex($table, self::INDEX)) {
            return;
        }

        $grammar = $connection->getQueryGrammar();
        $risk = $grammar->wrap('properties->risk');

        $key = match (true) {
            // MariaDB and MySQL before 8.0.13 cannot index an expression.
            $connection instanceof MySqlConnection
                && ($connection->isMaria() || version_compare($connection->getServerVersion(), '8.0.13', '<')) => null,
            // MySQL needs a length, and the collation JSON strings compare with.
            $connection instanceof MySqlConnection => "(cast({$risk} as char(255)) collate utf8mb4_bin)",
            in_array($connection->getDriverName(), ['pgsql', 'sqlite'], true) => "({$risk})",
            default => null,
        };

        if ($key === null) {
            return;
        }

        $connection->statement(sprintf(
            'create index %s on %s (%s, %s)',
            $grammar->wrap(self::INDEX),
            $grammar->wrapTable($table),
            $key,
            $grammar->wrap('created_at'),
        ));
    }

    public function down(): void
    {
        $schema = $this->connection()->getSchemaBuilder();
        $table = $this->tableName();

        if ($schema->hasTable($table) && $schema->hasIndex($table, self::INDEX)) {
            $schema->table($table, fn ($blueprint) => $blueprint->dropIndex(self::INDEX));
        }
    }

    protected function connection(): Connection
    {
        /** @var Connection */
        return Schema::connection($this->model()->getConnectionName())->getConnection();
    }

    protected function tableName(): string
    {
        return $this->model()->getTable();
    }

    protected function model(): Model
    {
        return new (ActivitylogCompat::activityModel());
    }
};
