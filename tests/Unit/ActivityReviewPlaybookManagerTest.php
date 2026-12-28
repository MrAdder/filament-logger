<?php

use Filament\Schemas\Schema;
use MrAdder\FilamentLogger\Support\ActivityReviewPlaybookManager;

it('provides built-in investigation playbooks', function () {
    $playbooks = ActivityReviewPlaybookManager::all();

    expect($playbooks)->toHaveKeys([
        'all_activity',
        'high_risk_incidents',
        'auth_anomalies',
        'failed_logins',
        'destructive_actions',
    ]);
});

it('resolves playbook url parameters with optional date preset', function () {
    $highRisk = ActivityReviewPlaybookManager::toUrlParameters('high_risk_incidents');
    $all = ActivityReviewPlaybookManager::toUrlParameters('all_activity');

    [$tab, $filters] = class_exists(Schema::class) ? ['tab', 'filters'] : ['activeTab', 'tableFilters'];

    expect($highRisk)->toBe([$tab => 'high_risk', $filters => ['created_at' => ['preset' => 'last_30_days']]])
        ->and($all)->toBe([$tab => 'all']);
});

it('returns empty parameters for unknown playbooks', function () {
    expect(ActivityReviewPlaybookManager::toUrlParameters('unknown-playbook'))->toBe([]);
});
