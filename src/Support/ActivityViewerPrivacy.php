<?php

namespace MrAdder\FilamentLogger\Support;

use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity as ActivityModel;
use TypeError;

final class ActivityViewerPrivacy
{
    /**
     * @return array<string, mixed>
     */
    public static function sanitizeProperties(mixed $properties, ?ActivityModel $activity = null): array
    {
        return LogDataSanitizer::sanitizeProperties($properties, [
            'preserve_sensitive_data' => self::canViewSensitiveData($activity),
            'redact_ip_addresses' => self::shouldRedactIpAddresses($activity),
        ]);
    }

    public static function canViewSensitiveData(?ActivityModel $activity = null): bool
    {
        $ability = self::sensitiveAbility();

        if ($ability === null) {
            return false;
        }

        return $activity instanceof ActivityModel
            ? Gate::check($ability, $activity)
            : Gate::check($ability);
    }

    /**
     * Whether the viewer may match text against stored values as they are.
     *
     * A search covers every activity at once, so the ability is checked against
     * the model class instead of a record. A rule that cannot answer without a
     * record is taken as a no: it might refuse some of the rows being searched,
     * and whether those match would reveal what they hold.
     */
    public static function canSearchSensitiveData(): bool
    {
        $ability = self::sensitiveAbility();

        if ($ability === null) {
            return false;
        }

        try {
            return Gate::check($ability, ActivitylogCompat::activityModel());
        } catch (TypeError) {
            return false;
        }
    }

    protected static function shouldRedactIpAddresses(?ActivityModel $activity = null): bool
    {
        return config('filament-logger.access.redact_ip_for_unauthorized_viewers', false)
            && ! self::canViewSensitiveData($activity);
    }

    protected static function sensitiveAbility(): ?string
    {
        $ability = config('filament-logger.authorization.sensitive_ability', 'viewSensitiveData');

        return is_string($ability) && filled($ability) ? $ability : null;
    }
}
