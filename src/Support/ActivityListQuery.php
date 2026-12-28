<?php

namespace MrAdder\FilamentLogger\Support;

use Filament\Resources\Pages\ListRecords;
use Livewire\Attributes\Url;
use ReflectionProperty;

/**
 * Builds the query string that opens the activity list on a tab with filters.
 *
 * Filament 4 renamed these parameters (`activeTab` to `tab`, `tableFilters` to
 * `filters`) and ignores the old names, so the names are read from the list
 * page of the installed version instead of being written down here.
 */
final class ActivityListQuery
{
    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public static function parameters(string $tab, array $filters = []): array
    {
        $parameters = [self::nameFor('activeTab') => $tab];

        if ($filters !== []) {
            $parameters[self::nameFor('tableFilters')] = $filters;
        }

        return $parameters;
    }

    private static function nameFor(string $property): string
    {
        $attribute = (new ReflectionProperty(ListRecords::class, $property))->getAttributes(Url::class)[0] ?? null;

        return $attribute?->newInstance()->as ?? $property;
    }

    private function __construct()
    {
        // This class only exposes static helpers and should not be instantiated.
    }
}
