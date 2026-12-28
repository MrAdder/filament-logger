# Activity Review UI

## Activity Screen Features

The activity list includes:

- broad search and filters
- saved review tabs
- date preset shortcuts
- investigation playbooks
- structured diff views
- CSV and JSON exports
- dashboard widgets for trends and hotspots

## Search and Filters

The search filter looks for text in the description, subject type, user name and properties. See [Search](/configuration#search) for how matching works and how to keep it fast.

You can also filter by:

- log name
- subject type
- risk level
- a single date, or a date preset
- text in the old or new values of a change

Filters, tabs and sorting combine, and exports use the same combination. To add your own filter, see [Extending](/extending#filters).

## Saved Filters and Date Presets

Saved filters are configured as tabs on the list page:

```php
'activity_filters' => [
    'date_presets' => [
        'today' => 'Today',
        'last_24_hours' => 'Last 24 Hours',
        'last_7_days' => 'Last 7 Days',
        'last_30_days' => 'Last 30 Days',
        'this_month' => 'This Month',
    ],
    'saved' => [
        'all' => [
            'label' => 'All Activity',
            'icon' => 'heroicon-o-bars-3-bottom-left',
        ],
        'high_risk' => [
            'label' => 'High Risk',
            'icon' => 'heroicon-o-shield-exclamation',
            'risk' => ['high'],
        ],
        'destructive' => [
            'label' => 'Deletes',
            'icon' => 'heroicon-o-trash',
            'events' => ['Deleted', 'Force Deleted'],
        ],
        'auth_issues' => [
            'label' => 'Auth Issues',
            'icon' => 'heroicon-o-lock-closed',
            'log_names' => ['Access'],
            'events' => ['Failed Login', 'Lockout'],
        ],
        'failed_logins' => [
            'label' => 'Failed Logins',
            'icon' => 'heroicon-o-exclamation-triangle',
            'log_names' => ['Access'],
            'events' => ['Failed Login'],
            'date_preset' => 'last_7_days',
        ],
        'destructive_recent' => [
            'label' => 'Recent Destructive',
            'icon' => 'heroicon-o-fire',
            'events' => ['Deleted', 'Force Deleted'],
            'date_preset' => 'last_7_days',
        ],
        'auth_anomalies' => [
            'label' => 'Auth Anomalies',
            'icon' => 'heroicon-o-finger-print',
            'log_names' => ['Access'],
            'events' => ['Failed Login', 'Lockout', 'Two Factor Recovery'],
            'date_preset' => 'last_30_days',
        ],
    ],
],
```

![High-risk activity tab](/art/activity-review-high-risk-tab.png)

![Deletes review tab](/art/activity-review-deletes-tab.png)

![Authentication issues tab](/art/activity-review-auth-issues-tab.png)

## Structured Diff Views

The activity detail page presents old and new values side by side:

- Fields that changed come first. Fields with the same value on both sides are folded away below them.
- Expanding a long value or a JSON payload highlights the lines that differ and folds long runs of matching lines. Click a fold to see them.
- Redacted values are shown as `[REDACTED]`. They always stay with the changed fields, because two different values look the same once redacted.

See [Diff Formatting](/configuration#diff-formatting) for the settings.

![Structured diff view](/art/view-screenshot-1.png)

![Redacted structured diff view](/art/activity-review-redacted-diff.png)

![Redacted changes table](/art/activity-review-redacted-changes.png)

## Exporting Audit Data

The activity screen includes CSV and JSON export actions that use the current tab, filters and sorting.

The actions only appear for users with the `exportActivity` ability, which is separate from being able to view the log. See [Export Authorization](/configuration#export-authorization).

For large logs, [queued exports](/configuration#queued-exports) build the file in the background and tell the user when it is ready. A queued export contains the same rows, newest first. [Export presets](/configuration#export-presets) save a set of columns and filters for reuse.

![Export menu options](/art/activity-review-export-menu.png)

You can customize the export columns and chunk size:

```php
'exports' => [
    'enabled' => true,
    'chunk_size' => 500,
    'columns' => [
        'id',
        'log_name',
        'event',
        'description',
        'subject_type',
        'subject_id',
        'causer_type',
        'causer_id',
        'causer_name',
        'risk',
        'tags',
        'properties',
        'created_at',
    ],
],
```

## Dashboard Widgets

Dashboard widgets help spot spikes and risky behavior quickly:

```php
'dashboard' => [
    'enabled' => true,
    'lookback_days' => 30,
    'top_limit' => 5,
],
```

The current widgets cover:

- total activity
- high-risk activity
- failed logins
- unique actors
- activity trend over time
- top users
- top events
- high-risk actions

Widget stat cards and chart headings can be used as drill-down shortcuts into the activity review page. Each shortcut opens the resource using a matching playbook, which applies the configured tab preset and optional date filter parameters.

## Investigation Playbooks

Playbooks provide one-click review paths by bundling a saved tab preset with an optional date preset:

```php
'activity_playbooks' => [
    'all_activity' => [
        'label' => 'All Activity',
        'icon' => 'heroicon-o-bars-3-bottom-left',
        'preset' => 'all',
    ],
    'high_risk_incidents' => [
        'label' => 'High Risk Incidents',
        'icon' => 'heroicon-o-shield-exclamation',
        'preset' => 'high_risk',
        'date_preset' => 'last_30_days',
    ],
    'auth_anomalies' => [
        'label' => 'Auth Anomalies',
        'icon' => 'heroicon-o-finger-print',
        'preset' => 'auth_anomalies',
        'date_preset' => 'last_30_days',
    ],
    'failed_logins' => [
        'label' => 'Failed Logins',
        'icon' => 'heroicon-o-exclamation-triangle',
        'preset' => 'failed_logins',
        'date_preset' => 'last_7_days',
    ],
    'destructive_actions' => [
        'label' => 'Destructive Actions',
        'icon' => 'heroicon-o-fire',
        'preset' => 'destructive_recent',
        'date_preset' => 'last_7_days',
    ],
],
```

### Playbooks Quick Start

1. Keep the default `activity_playbooks` config or add your own keys.
2. Open the Activity resource and use the **Playbooks** header action.
3. Click a playbook to open the matching review tab and date scope automatically.

### Custom Playbook Example

You can add a custom playbook for your own workflow:

```php
'activity_playbooks' => [
    'sensitive_changes_last_24h' => [
        'label' => 'Sensitive Changes (24h)',
        'icon' => 'heroicon-o-key',
        'preset' => 'high_risk',
        'date_preset' => 'last_24_hours',
    ],
],
```

### Deep-Link Example

You can link straight to a filtered view. Filament renamed the query parameters in version 4:

```text
# Filament 4 and 5
/admin/activity-logs?tab=high_risk&filters[created_at][preset]=last_30_days

# Filament 3
/admin/activity-logs?activeTab=high_risk&tableFilters[created_at][preset]=last_30_days
```

::: warning Known issue on Filament 4 and 5
The links built by playbooks and dashboard widgets still use the Filament 3 parameters, so on Filament 4 and 5 they open the activity list without the tab or date filter. Choose the tab and date preset by hand, or link with the parameters above, until this is fixed.
:::

The Activity page header includes a **Playbooks** action group, and dashboard drill-down links use these playbooks to open coherent filtered review views.

![Activity overview dashboard widgets](/art/activity-review-dashboard-widgets.png)

## Retention and Pruning

Prune old activity records with:

```bash
php artisan filament-logger:prune
```

Examples:

```bash
php artisan filament-logger:prune --days=90
php artisan filament-logger:prune --days=90 --log-name=Access --log-name=Resource
php artisan filament-logger:prune --days=90 --except-log-name=Notification
php artisan filament-logger:prune --dry-run
```

You can also set defaults in config:

```php
'pruning' => [
    'days' => 365,
    'only' => [],
    'except' => [],
],
```

Recommended scheduler entry:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('filament-logger:prune')->daily();
```
