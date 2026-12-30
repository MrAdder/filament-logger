<?php

namespace MrAdder\FilamentLogger\Tests\Feature;

use Filament\Panel;
use MrAdder\FilamentLogger\Support\ActivityReviewLink;
use MrAdder\FilamentLogger\Tests\PanelTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Activitylog\Models\Activity;

/**
 * Opens the links in a real panel. Checking the text of a URL is not enough:
 * Filament ignores parameters it does not know and shows the whole list.
 */
class ActivityReviewLinkNavigationTest extends PanelTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
