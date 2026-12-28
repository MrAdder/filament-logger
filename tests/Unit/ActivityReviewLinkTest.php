<?php

use Filament\Schemas\Schema;
use MrAdder\FilamentLogger\Support\ActivityReviewLink;
use MrAdder\FilamentLogger\Widgets\HighRiskActionsChartWidget;
use MrAdder\FilamentLogger\Widgets\TopEventsChartWidget;

class ActivityReviewLinkFakeResource
{
    /**
     * @param  array<int, mixed>  $arguments
     */
    public static function getUrl(...$arguments): string
    {
        $parameters = is_array($arguments[1] ?? null) ? $arguments[1] : [];
        $query = http_build_query($parameters);

        return 'https://example.test/activity'.($query !== '' ? '?'.$query : '');
    }
}

/**
 * Filament 4 renamed the list page's query parameters.
 */
function reviewLinkTabParameter(): string
{
    return class_exists(Schema::class) ? 'tab' : 'activeTab';
}

function reviewLinkFiltersParameter(): string
{
    return class_exists(Schema::class) ? 'filters' : 'tableFilters';
}

it('builds activity resource links for saved presets', function () {
    config()->set('filament-logger.activity_resource', ActivityReviewLinkFakeResource::class);

    $url = ActivityReviewLink::toSavedPreset('high_risk');

    expect($url)
        ->toBe('https://example.test/activity?'.reviewLinkTabParameter().'=high_risk');
});

it('builds activity resource links for playbooks', function () {
    config()->set('filament-logger.activity_resource', ActivityReviewLinkFakeResource::class);

    $url = ActivityReviewLink::toPlaybook('high_risk_incidents');

    expect($url)
        ->toBe('https://example.test/activity?'.http_build_query([
            reviewLinkTabParameter() => 'high_risk',
            reviewLinkFiltersParameter() => ['created_at' => ['preset' => 'last_30_days']],
        ]));
});

it('returns null when no activity resource is configured', function () {
    config()->set('filament-logger.activity_resource', null);

    expect(ActivityReviewLink::toSavedPreset('all'))->toBeNull();
});

it('renders chart headings with drill-down links', function () {
    config()->set('filament-logger.activity_resource', ActivityReviewLinkFakeResource::class);

    $highRiskHeading = (string) (new HighRiskActionsChartWidget)->getHeading();
    $topEventsHeading = (string) (new TopEventsChartWidget)->getHeading();

    expect($highRiskHeading)
        ->toContain('?'.reviewLinkTabParameter().'=high_risk')
        ->and($topEventsHeading)
        ->toContain('?'.reviewLinkTabParameter().'=all');
});
