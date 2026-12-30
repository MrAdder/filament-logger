<?php

namespace MrAdder\FilamentLogger\Tests\Feature;

use Illuminate\Support\Facades\Gate;
use MrAdder\FilamentLogger\Resources\ActivityResource;
use MrAdder\FilamentLogger\Support\ActivityExportCriteria;
use MrAdder\FilamentLogger\Support\ActivityExportPresetManager;
use MrAdder\FilamentLogger\Support\ActivityListQuery;
use MrAdder\FilamentLogger\Support\ActivityViewerPrivacy;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TestUser;
use MrAdder\FilamentLogger\Tests\PanelTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Activitylog\Models\Activity;

/**
 * A filter that matches redacted values reveals them: whether a row is listed
 * says if a guess was right, one character at a time.
 */
class RedactedValueSearchTest extends PanelTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('filament-logger.access.redact_ip_for_unauthorized_viewers', true);

        Activity::query()->forceCreate([
            'log_name' => 'Resource',
            'event' => 'Updated',
            'description' => 'raw-values',
            'properties' => [
                'ip' => '203.0.113.42',
                'tags' => ['refund-tag'],
                'old' => ['api_token' => 'sk_old_9x2a'],
                'attributes' => ['api_token' => 'sk_new_7b4c'],
            ],
        ]);

        $this->actingAs(TestUser::create(['name' => 'Viewer', 'email' => 'viewer@example.test']));
    }

    /**
     * @param  array<string, mixed>  $right
     * @param  array<string, mixed>  $wrong
     */
    #[DataProvider('filtersOnRedactedValues')]
    public function test_a_right_guess_looks_the_same_as_a_wrong_one(array $right, array $wrong): void
    {
        $shown = json_encode(ActivityViewerPrivacy::sanitizeProperties(Activity::query()->sole()->properties));
        $this->assertStringNotContainsString('203.0.113.42', $shown);
        $this->assertStringNotContainsString('sk_', $shown);

        $this->assertSame($this->isListed($wrong), $this->isListed($right));
    }

    /**
     * @return array<string, array{array<string, mixed>, array<string, mixed>}>
     */
    public static function filtersOnRedactedValues(): array
    {
        return [
            'search for part of an IP address' => [['search' => ['query' => '203.0.113.4']], ['search' => ['query' => '203.0.113.9']]],
            'search for part of a token' => [['search' => ['query' => 'sk_old_9']], ['search' => ['query' => 'sk_old_1']]],
            'old value' => [['properties->old' => ['old' => 'sk_old_9']], ['properties->old' => ['old' => 'sk_old_1']]],
            'new value' => [['properties->attributes' => ['new' => 'sk_new_7']], ['properties->attributes' => ['new' => 'sk_new_1']]],
        ];
    }

    public function test_the_old_and_new_filters_are_only_offered_to_viewers_who_may_use_them(): void
    {
        // Filament 4 drops the ">" from the field's id.
        $field = '/for="[^"]*properties-(?:&gt;|>)?old/';

        $this->assertDoesNotMatchRegularExpression($field, $this->listHtml([]));

        Gate::define('viewSensitiveData', fn (): bool => true);

        $this->assertMatchesRegularExpression($field, $this->listHtml([]));
    }

    /**
     * @param  array<string, mixed>  $right
     * @param  array<string, mixed>  $wrong
     */
    #[DataProvider('filtersOnRedactedValues')]
    public function test_filters_match_stored_values_for_authorized_viewers(array $right, array $wrong): void
    {
        Gate::define('viewSensitiveData', fn (): bool => true);

        $this->assertTrue($this->isListed($right));
        $this->assertFalse($this->isListed($wrong));
    }

    public function test_tags_stay_searchable_for_everyone(): void
    {
        $this->assertTrue($this->isListed(['search' => ['query' => 'refund-tag']]));
    }

    public function test_tags_are_not_searchable_when_they_are_redacted(): void
    {
        config()->set('filament-logger.sensitive_keys', ['tags']);

        $this->assertFalse($this->isListed(['search' => ['query' => 'refund-tag']]));
    }

    /**
     * @param  array<string, mixed>  $right
     * @param  array<string, mixed>  $wrong
     */
    #[DataProvider('filtersOnRedactedValues')]
    public function test_exports_do_not_match_redacted_values(array $right, array $wrong): void
    {
        foreach ([$right, $wrong] as $filters) {
            $this->assertSame(0, ActivityExportCriteria::fromTableFilters($filters)->apply(Activity::query())->count());
            $this->assertSame(0, ActivityExportPresetManager::apply(Activity::query(), ['filters' => $filters])->count());
        }
    }

    public function test_a_policy_that_answers_without_a_record_can_allow_searching(): void
    {
        Gate::policy(Activity::class, get_class(new class
        {
            public function viewSensitiveData(TestUser $user, ?Activity $activity = null): bool
            {
                return true;
            }
        }));

        $this->assertTrue(ActivityViewerPrivacy::canSearchSensitiveData());
    }

    public function test_a_policy_that_needs_a_record_does_not_allow_searching(): void
    {
        Gate::policy(Activity::class, get_class(new class
        {
            public function viewSensitiveData(TestUser $user, Activity $activity): bool
            {
                return true;
            }
        }));

        $this->assertTrue(ActivityViewerPrivacy::canViewSensitiveData(Activity::query()->sole()));
        $this->assertFalse(ActivityViewerPrivacy::canSearchSensitiveData());
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function isListed(array $filters): bool
    {
        return preg_match($this->rowPattern('raw-values'), $this->listHtml($filters)) === 1;
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function listHtml(array $filters): string
    {
        return (string) $this->get(ActivityResource::getUrl('index', ActivityListQuery::parameters('all', $filters)))
            ->assertOk()
            ->getContent();
    }
}
