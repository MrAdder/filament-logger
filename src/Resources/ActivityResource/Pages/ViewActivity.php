<?php

namespace MrAdder\FilamentLogger\Resources\ActivityResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;
use MrAdder\FilamentLogger\Support\ActivityCausers;

class ViewActivity extends ViewRecord
{
    public static function getResource(): string
    {
        return config('filament-logger.activity_resource');
    }

    /**
     * Livewire restores the record without the resource's eager loads.
     */
    public function hydrate(): void
    {
        if ($this->record instanceof Model) {
            ActivityCausers::guard($this->record);
        }
    }
}
