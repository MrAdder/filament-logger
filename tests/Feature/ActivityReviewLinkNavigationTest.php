<?php

namespace MrAdder\FilamentLogger\Tests\Feature;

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
use MrAdder\FilamentLogger\Support\ActivityReviewLink;
use MrAdder\FilamentLogger\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;
use Spatie\Activitylog\Models\Activity;

/**
 * Opens the links in a real panel. Checking the text of a URL is not enough:
 * Filament ignores parameters it does not know and shows the whole list.
 *
 * A class rather than Pest functions, because it needs a panel registered
 * before the application boots.
 */
class ActivityReviewLinkNavigationTest extends TestCase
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

        $this->activity('recent-high-risk', 'high', 1);
        $this->activity('recent-low-risk', 'low', 1);
        $this->activity('old-high-risk', 'high', 60);
    }

    /**
     * @param  array<int, string>  $visible
     * @param  array<int, string>  $hidden
     */
    #[DataProvider('links')]
    public function test_it_opens_the_list_filtered(string $method, string $key, array $visible, array $hidden): void
    {
        $url = ActivityReviewLink::{$method}($key);

        $this->assertIsString($url);

        $html = (string) $this->get($url)->assertOk()->getContent();

        foreach ($visible as $description) {
            $this->assertMatchesRegularExpression($this->rowPattern($description), $html, "[{$description}] should be listed.");
        }

        foreach ($hidden as $description) {
            $this->assertDoesNotMatchRegularExpression($this->rowPattern($description), $html, "[{$description}] should be filtered out.");
        }
    }

    /**
     * @return array<string, array{string, string, array<int, string>, array<int, string>}>
     */
    public static function links(): array
    {
        return [
            'playbook with a date preset' => ['toPlaybook', 'high_risk_incidents', ['recent-high-risk'], ['recent-low-risk', 'old-high-risk']],
            'playbook without filters' => ['toPlaybook', 'all_activity', ['recent-high-risk', 'recent-low-risk', 'old-high-risk'], []],
            'saved tab' => ['toSavedPreset', 'high_risk', ['recent-high-risk', 'old-high-risk'], ['recent-low-risk']],
        ];
    }

    /**
     * The table does not show descriptions, so rows are found by record key.
     */
    private function rowPattern(string $description): string
    {
        $key = Activity::query()->where('description', $description)->sole()->getKey();

        return '/wire:key="[^"]*table\.records\.'.$key.'"/';
    }

    private function activity(string $description, string $risk, int $daysAgo): void
    {
        $activity = new Activity;
        $activity->forceFill([
            'log_name' => 'Resource',
            'event' => 'Updated',
            'description' => $description,
            'properties' => ['risk' => $risk],
            'created_at' => now()->subDays($daysAgo),
        ])->save();
    }
}
