<?php

namespace MrAdder\FilamentLogger\Tests\Fixtures\View;

use Illuminate\View\Component;

/**
 * Stands in for the wrapper Filament puts around an infolist entry.
 */
class EntryWrapper extends Component
{
    public function render(): string
    {
        return '<div>{{ $slot }}</div>';
    }
}
