<?php

namespace MrAdder\FilamentLogger\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ActivityExporter
{
    /**
     * Metadata keys that are safe to echo back in the response header. Anything
     * else (notably the raw request filters) stays in the file body, where it
     * is not subject to the server's header size limit.
     *
     * @var array<int, string>
     */
    protected const HEADER_METADATA_KEYS = [
        'exported_at',
        'exported_by',
        'exported_by_name',
        'preset',
        'source',
        'columns',
    ];

    /**
     * Most servers reject header blocks larger than 8 KB. Stay well under it.
     */
    protected const MAX_HEADER_BYTES = 4096;

    /**
     * Values starting with one of these characters are interpreted as a formula
     * by Excel, LibreOffice, and Google Sheets. Audit descriptions carry
     * attacker-influenced text (model labels, failed-login identifiers), so
     * every cell is neutralised before it is written.
     *
     * @var array<int, string>
     */
    protected const FORMULA_PREFIXES = ['=', '+', '-', '@', "\t", "\r"];

    /**
     * @param  Builder<Model>  $query
     * @param  array<int, string>|null  $columns
     * @param  array<string, mixed>|null  $metadata
     */
    public function toCsv(Builder $query, ?array $columns = null, ?array $metadata = null): StreamedResponse
    {
        $columns = $this->resolveColumns($columns);
        $metadata = $this->resolveMetadata($metadata, $columns);
        $embed = $this->shouldEmbedMetadata($metadata);

        $response = response()->streamDownload(function () use ($query, $columns, $metadata, $embed): void {
            $handle = fopen('php://output', 'wb');

            if (! is_resource($handle)) {
                return;
            }

            $this->writeCsv($handle, $query, $columns, $metadata, $embed);

            fclose($handle);
        }, $this->fileName('csv'), [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);

        return $this->withMetadataHeader($response, $metadata);
    }

    /**
     * Write an export to an open stream and report how many rows it contained.
     *
     * This is the path queued exports use; the streamed download methods share
     * the same writers so both formats stay identical.
     *
     * @param  resource  $handle
     * @param  Builder<Model>  $query
     * @param  array<int, string>|null  $columns
     * @param  array<string, mixed>|null  $metadata
     */
    public function writeTo(
        mixed $handle,
        string $format,
        Builder $query,
        ?array $columns = null,
        ?array $metadata = null,
    ): int {
        $columns = $this->resolveColumns($columns);
        $metadata = $this->resolveMetadata($metadata, $columns);
        $embed = $this->shouldEmbedMetadata($metadata);

        return $format === 'json'
            ? $this->writeJson($handle, $query, $columns, $metadata, $embed)
            : $this->writeCsv($handle, $query, $columns, $metadata, $embed);
    }

    /**
     * @param  resource  $handle
     * @param  Builder<Model>  $query
     * @param  array<int, string>  $columns
     * @param  array<string, mixed>  $metadata
     */
    protected function writeCsv(mixed $handle, Builder $query, array $columns, array $metadata, bool $embed): int
    {
        if ($embed) {
            fwrite($handle, '#METADATA:'.$this->encode($metadata)."\n");
        }

        fputcsv($handle, $columns, ',', '"', '');

        $rows = 0;

        $this->streamRows($query, function (array $row) use ($handle, $columns, &$rows): void {
            fputcsv($handle, array_map(
                fn (string $column): mixed => $this->escapeCsvValue($row[$column] ?? null),
                $columns,
            ), ',', '"', '');

            $rows++;
        });

        return $rows;
    }

    /**
     * @param  resource  $handle
     * @param  Builder<Model>  $query
     * @param  array<int, string>  $columns
     * @param  array<string, mixed>  $metadata
     */
    protected function writeJson(mixed $handle, Builder $query, array $columns, array $metadata, bool $embed): int
    {
        // With metadata the payload is an object wrapping the rows; without it
        // the payload stays a bare array for backwards compatibility.
        fwrite($handle, $embed
            ? '{"metadata":'.$this->encode($metadata).',"rows":['
            : '[');

        $rows = 0;

        $this->streamRows($query, function (array $row) use ($handle, $columns, &$rows): void {
            if ($rows > 0) {
                fwrite($handle, ',');
            }

            fwrite($handle, (string) json_encode(
                array_intersect_key($row, array_flip($columns)),
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            ));

            $rows++;
        });

        fwrite($handle, $embed ? ']}' : ']');

        return $rows;
    }

    /**
     * @param  Builder<Model>  $query
     * @param  array<int, string>|null  $columns
     * @param  array<string, mixed>|null  $metadata
     */
    public function toJson(Builder $query, ?array $columns = null, ?array $metadata = null): StreamedResponse
    {
        $columns = $this->resolveColumns($columns);
        $metadata = $this->resolveMetadata($metadata, $columns);
        $embed = $this->shouldEmbedMetadata($metadata);

        $response = response()->streamDownload(function () use ($query, $columns, $metadata, $embed): void {
            $handle = fopen('php://output', 'wb');

            if (! is_resource($handle)) {
                return;
            }

            $this->writeJson($handle, $query, $columns, $metadata, $embed);

            fclose($handle);
        }, $this->fileName('json'), [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);

        return $this->withMetadataHeader($response, $metadata);
    }

    /**
     * @param  array<int, string>|null  $columns
     * @return array<int, string>
     */
    protected function resolveColumns(?array $columns): array
    {
        return $columns ?? config('filament-logger.exports.columns', $this->defaultColumns());
    }

    /**
     * @param  array<string, mixed>|null  $metadata
     * @param  array<int, string>  $columns
     * @return array<string, mixed>
     */
    protected function resolveMetadata(?array $metadata, array $columns): array
    {
        $metadata ??= [];
        $metadata['exported_at'] ??= now()->toIso8601String();
        $metadata['columns'] ??= $columns;

        return $metadata;
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    protected function shouldEmbedMetadata(array $metadata): bool
    {
        return (bool) ($metadata['embed'] ?? config('filament-logger.exports.embed_metadata', false));
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    protected function withMetadataHeader(StreamedResponse $response, array $metadata): StreamedResponse
    {
        $header = $this->encode(array_intersect_key(
            $metadata,
            array_flip(static::HEADER_METADATA_KEYS),
        ));

        if ($header === null || strlen($header) > static::MAX_HEADER_BYTES) {
            return $response;
        }

        $response->headers->set('X-Activity-Export-Metadata', $header);

        return $response;
    }

    /**
     * @param  array<string, mixed>  $value
     */
    protected function encode(array $value): ?string
    {
        try {
            return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Prefix formula-triggering values with a single quote so spreadsheet
     * software treats them as text.
     */
    protected function escapeCsvValue(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        return in_array($value[0], static::FORMULA_PREFIXES, true)
            ? "'".$value
            : $value;
    }

    protected function fileName(string $extension): string
    {
        return 'activity-export-'.now()->format('Ymd-His').'.'.$extension;
    }

    /**
     * @param  Builder<Model>  $query
     * @param  callable(array<string, mixed>): void  $callback
     */
    protected function streamRows(Builder $query, callable $callback): void
    {
        $chunkSize = max((int) config('filament-logger.exports.chunk_size', 500), 1);

        $query = $this->stabilizePaging($query)->with(ActivityCausers::eagerLoad());

        $write = function ($activities) use ($callback): void {
            foreach ($activities as $activity) {
                $callback($this->formatRow($activity));
            }
        };

        $pages = ActivityExportPages::for($query, $chunkSize);

        $pages instanceof ActivityExportPages
            ? $pages->each($write)
            : $query->chunk($chunkSize, $write);
    }

    /**
     * Rows are read in pages, so the order has to be total and the set
     * must not grow underneath it. Activities sharing a timestamp can otherwise
     * swap pages, and new activity pushes rows already read onto the next one;
     * either way rows are skipped or repeated.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    protected function stabilizePaging(Builder $query): Builder
    {
        $query = clone $query;
        $model = $query->getModel();
        $key = $model->getQualifiedKeyName();

        if ($model->getIncrementing()) {
            $lastKey = (clone $query)->reorder()->max($key);

            if ($lastKey !== null) {
                $query->where($key, '<=', $lastKey);
            }
        }

        $orders = collect($query->getQuery()->orders ?? []);

        if ($orders->contains(fn (array $order): bool => in_array($order['column'] ?? null, [$key, $model->getKeyName()], true))) {
            return $query;
        }

        return $query->orderBy($key, data_get($orders->last(), 'direction', 'asc'));
    }

    /**
     * @return array<string, mixed>
     */
    protected function formatRow(mixed $activity): array
    {
        $properties = ActivityViewerPrivacy::sanitizeProperties(ActivityChanges::properties($activity), $activity);

        return [
            'id' => $activity->getKey(),
            'log_name' => $activity->log_name,
            'event' => $activity->event,
            'description' => $activity->description,
            'subject_type' => $activity->subject_type,
            'subject_id' => $activity->subject_id,
            'causer_type' => $activity->causer_type,
            'causer_id' => $activity->causer_id,
            'causer_name' => $activity->causer?->name,
            'risk' => data_get($properties, 'risk'),
            'tags' => json_encode(data_get($properties, 'tags', []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'properties' => json_encode($properties, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'created_at' => optional($activity->created_at)?->toIso8601String(),
        ];
    }

    /**
     * @return array<int, string>
     */
    protected function defaultColumns(): array
    {
        return [
            'id',
            'log_name',
            'event',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',
            'causer_name',
            'risk',
            'tags',
            'properties',
            'created_at',
        ];
    }
}
