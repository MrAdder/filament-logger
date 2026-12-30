<?php

namespace MrAdder\FilamentLogger\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\Facades\Filament;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Panel;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Livewire\LivewireServiceProvider;
use MrAdder\FilamentLogger\Resources\ActivityResource;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;
use Spatie\Activitylog\Models\Activity;

/**
 * Opens activity pages in a real panel.
 *
 * Tests extend this as classes rather than Pest functions, because the panel
 * has to be registered before the application boots.
 */
abstract class PanelTestCase extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [
            LivewireServiceProvider::class,
            BladeCaptureDirectiveServiceProvider::class,
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            SupportServiceProvider::class,
            ActionsServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            NotificationsServiceProvider::class,
            ...(class_exists(SchemasServiceProvider::class) ? [SchemasServiceProvider::class] : []),
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            ...parent::getPackageProviders($app),
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        // Views compile differently with these providers, so they must not share
        // a cache with the tests that run without them.
        config()->set('view.compiled', storage_path('framework/views-panel'));

        config()->set('filament-logger.authorization.strict', false);
        config()->set('filament-logger.activity_resource', ActivityResource::class);

        Filament::registerPanel(
            Panel::make()
                ->id('links')
                ->path('links')
                ->default()
                ->middleware([StartSession::class, ShareErrorsFromSession::class])
                ->resources([ActivityResource::class])
        );
    }

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('links'));
    }

    /**
     * The table does not show descriptions, so rows are found by record key.
     */
    protected function rowPattern(string $description): string
    {
        $key = Activity::query()->where('description', $description)->sole()->getKey();

        return '/wire:key="[^"]*table\.records\.'.$key.'"/';
    }
}
