# Configuration Guide

## What Gets Logged

Out of the box the package logs:

- Filament resource model events
- auth and access activity
- notification events

Each of these can be turned off with its own `enabled` key: `resources.enabled`, `access.enabled` and `notifications.enabled`.

If you want to log additional non-resource models, register them in `filament-logger.models.register`.

## Resource Logging

Resource observers are enabled by default and can ignore noisy attributes globally, per model, or per Filament resource:

```php
'resources' => [
    'enabled' => true,
    'ignore' => ['updated_at', 'remember_token'],
    'ignore_for_models' => [
        App\Models\User::class => ['last_seen_at', 'login_count'],
    ],
    'ignore_for_resources' => [
        App\Filament\Resources\UserResource::class => ['last_seen_at', 'login_count'],
    ],
],
```

To leave a resource out altogether, list it in `resources.exclude`:

```php
'resources' => [
    'exclude' => [
        App\Filament\Resources\DraftResource::class,
    ],
],
```

## Model Logging

Register additional Eloquent models that are not managed through Filament resources:

```php
'models' => [
    'enabled' => true,
    'register' => [
        App\Models\User::class,
    ],
    'ignore' => ['updated_at', 'remember_token'],
    'ignore_for' => [
        App\Models\User::class => ['last_seen_at', 'login_count'],
    ],
],
```

## Access Logging

Auth event logging is configurable per event:

```php
'access' => [
    'events' => [
        'login' => true,
        'logout' => true,
        'failed' => true,
        'lockout' => true,
        'password_reset' => true,
        'two_factor_recovery' => true,
    ],
],
```

The 2FA recovery event is only registered when the Fortify event class is available.

Each entry stores the user agent, cut to `user_agent_max_length` characters, unless `store_user_agent` is `false`. A failed login also stores what the person tried to sign in with. `identifier_keys` lists the credential fields that may be kept, so add yours if people sign in with something else:

```php
'access' => [
    'store_user_agent' => true,
    'user_agent_max_length' => 255,
    'identifier_keys' => ['email', 'username', 'login'],
],
```

In multi-guard applications, you can scope guard-based access logging with `access.guards`:

```php
'access' => [
    'guards' => ['web'],
],
```

Guard filter behavior:

- `null` (default): log access events for all guards
- `['web']` (or any list): for events with a `guard` property (`Login`, `Logout`, `Failed`), only listed guards are logged
- events without a `guard` property (`Lockout`, `PasswordReset`, and optional Fortify recovery-code events) continue to be logged

This keeps panel access logs focused in apps that also have storefront or customer guards.

You can also redact stored IP addresses at view/export time for users who do not pass the sensitive-data policy ability:

```php
'authorization' => [
    'sensitive_ability' => 'viewSensitiveData',
],

'access' => [
    'store_ip' => true,
    'anonymize_ip' => false,
    'redact_ip_for_unauthorized_viewers' => true,
],
```

This is useful when security reviewers need full IP addresses but most admin users should only see `[REDACTED]`.

## Notification Logging

Sent and failed notifications are logged by name. The recipient is left out unless you ask for it, and is masked when you do:

```php
'notifications' => [
    'enabled' => true,
    'log_recipient' => false,
    'mask_recipient' => true,
],
```

## Navigation and Display

These settings place the activity log in your panel and format its dates:

```php
'datetime_format' => 'd/m/Y H:i:s',
'date_format' => 'd/m/Y',

'navigation_sort' => null,
'scoped_to_tenant' => true,

'resources' => [
    'navigation_group' => 'Settings',
    'cluster' => null,
],
```

`scoped_to_tenant` only matters in panels with tenancy. See the [tenancy recipe](/recipes#tenancy).

## Sensitive Key Redaction

The package redacts passwords, tokens, secrets and recovery codes by default. Setting `sensitive_keys` replaces that list, so keep the defaults you need when you add your own.

This applies recursively across `old`, `attributes`, metadata, exports, and the activity detail view.

```php
'redacted_placeholder' => '[REDACTED]',

'sensitive_keys' => [
    'password',
    'api_token',
    'client_secret',
    'webhook_url',
    'authorization',
    'ip_address',
],
```

The matcher normalizes key names, so values like `request_authorization`, `client-secret`, and nested `profile.ip_address` payloads will also be caught.

## Diff Formatting

The activity detail page renders old and new values using a structured diff view. You can adjust how large values are displayed:

```php
'diff' => [
    'collapse_after' => 120,
    'pretty_print_json' => true,
    'max_rows' => 500,
],
```

- Fields with the same value on both sides are collapsed below the ones that changed. Redacted fields, IP addresses and user agents always stay with the changed ones, because hiding or shortening two different values can make them look the same.
- When a long value is expanded, the lines that differ are highlighted, long runs of matching lines are folded, and its preview starts from the first difference.
- An activity with more than `max_rows` fields shows the changed ones first and says how many were left out. Exports always contain everything.

## Risk Tagging

High-risk activity can be tagged automatically based on specific events or changed attributes:

```php
'risk' => [
    'high' => [
        'events' => [
            'Deleted',
            'Force Deleted',
            'Failed Login',
            'Lockout',
        ],
        'change_keys' => [
            'role',
            'role_id',
            'roles',
            'permission',
            'permissions',
        ],
    ],
],
```

## Alert Throttling

Sensitive activity alerts can be throttled per rule to reduce noise from repeated matching events:

```php
'alerts' => [
    'cache_store' => 'redis',
    'rules' => [
        'destructive_activity' => [
            'events' => ['Deleted', 'Force Deleted'],
            'cooldown_minutes' => 10,
        ],
    ],
],
```

Cooldown keys are stored in the default cache store unless you set `alerts.cache_store`.

Threshold rules (`'type' => 'threshold'`) alert as soon as the count in the window reaches the threshold, and keep alerting while it stays above it. To keep that to one alert per spike they default their cooldown to `window_minutes`. Set `cooldown_minutes` explicitly to override.

## Alert Delivery

Alerts are dispatched from model observers, so by default a slow or unreachable webhook adds its timeout to the action being audited. Move delivery onto the queue to avoid that:

```php
'alerts' => [
    'queue' => true,
    'queue_connection' => 'redis',
    'queue_name' => 'audit-alerts',
    'webhook_timeout' => 5,
],
```

With `queue` enabled, mail alerts are queued and webhooks are dispatched as `MrAdder\FilamentLogger\Jobs\SendActivityAlertWebhook`, which retries failed deliveries three times. With it disabled the behaviour is unchanged: everything is sent inline.

Webhook responses are checked. A non-2xx response counts as a failed delivery, which releases the rule cooldown so the next matching activity retries rather than being silently suppressed.

## Alert Channels

Four channels ship with the package: `mail`, `slack`, `discord`, and `webhook`.

`webhook` is the generic channel for anything that is not Slack or Discord. It receives a structured JSON payload rather than a service-specific shape:

```php
'alerts' => [
    'webhook' => [
        'url' => env('AUDIT_WEBHOOK_URL'),
        'headers' => [
            'Authorization' => 'Bearer '.env('AUDIT_WEBHOOK_TOKEN'),
        ],
    ],
],
```

```json
{
    "title": "Destructive activity detected",
    "message": "Record deleted\nEvent: Deleted\nLog: Resource\n...",
    "rule": "Destructive Activity",
    "count": 1,
    "activity": {
        "id": 4213,
        "log_name": "Resource",
        "event": "Deleted",
        "description": "Order Deleted by Dan",
        "risk": "high",
        "risk_reasons": "destructive",
        "subject_type": "App\\Models\\Order",
        "subject_id": 42,
        "causer_type": "App\\Models\\User",
        "causer_id": 1,
        "logged_at": "2026-08-10 14:03:11"
    }
}
```

Any rule can override the endpoint for a channel with `webhook_url`, `slack_url`, or `discord_url`, which is useful for routing high-risk rules to a different destination.

## Alert Message Templates

A rule can define `title` and `message` templates. Both accept `:placeholder` tokens:

```php
'rules' => [
    'role_changes' => [
        'channels' => ['slack'],
        'risk_reasons' => ['role_change', 'permission_change'],
        'title' => '[:risk] :rule on :subject',
        'message' => ':causer changed :subject at :logged_at (:risk_reasons)',
    ],
],
```

| Placeholder | Value |
|---|---|
| `:rule` | Rule name, headline-cased |
| `:event` | Activity event |
| `:log_name` | Activity log name |
| `:description` | Activity description |
| `:risk` | Resolved risk level |
| `:risk_reasons` | Comma-separated risk reasons |
| `:subject` / `:subject_type` / `:subject_id` | Subject label and parts |
| `:causer` / `:causer_type` / `:causer_id` | Causer label and parts |
| `:logged_at` | When the activity was recorded |
| `:count` | Matching activities (always `1` outside a digest) |
| `:window` | Digest window in minutes |
| `:threshold` | Threshold for threshold rules |

Rules without templates keep the built-in wording, and the existing `label` key still works as the title.

## Digest Alerts

A busy rule can batch its matches into one alert instead of firing per event:

```php
'rules' => [
    'destructive_activity' => [
        'channels' => ['slack'],
        'events' => ['Deleted', 'Force Deleted'],
        'digest' => true,
        'digest_minutes' => 60,
        'digest_title' => ':count deletions in the last :window minutes',
        'digest_message' => 'Latest: :description',
    ],
],
```

The first matching activity opens a window. Everything matching during that window is counted, and one alert is sent when it closes, carrying `:count`.

Digests are released two ways. Schedule the command for reliable, on-time delivery:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('filament-logger:send-alert-digests')->everyFiveMinutes();
```

As a fallback, an expired window is also released when the next matching activity arrives, so digests still work without a scheduler — they just wait for the next event. Run `filament-logger:send-alert-digests --force` to flush everything pending immediately.

Digest rules ignore `cooldown_minutes`: the window already provides the throttling. `alerts.digest_sample_size` (25) limits how many activity ids a digest keeps as examples. It does not limit `:count`.

## Risk Heuristics

Beyond the `risk.high` events and change keys, the package detects named risk reasons that alert rules can filter on with `risk_reasons`:

| Reason | Default level | Triggered by |
|---|---|---|
| `destructive` | high | `Deleted`, `Force Deleted` |
| `auth_failure` | high | `Failed Login`, `Lockout` |
| `role_change` | high | `risk.high.change_keys` |
| `permission_change` | high | `ability`, `abilities`, `scope`, `scopes`, `is_admin`, `is_super_admin` |
| `credential_change` | high | `password`, `email`, `username`, `Password Reset` |
| `two_factor_change` | high | `two_factor_*` keys, `Two Factor Recovery` |
| `account_status_change` | medium | `status`, `active`, `is_active`, `blocked_at`, `banned_at`, `suspended_at`, `email_verified_at` |

When several match, the most severe level wins. Each is configurable under `risk.heuristics`; set one to an empty array to disable it, or add your own:

```php
'risk' => [
    'heuristics' => [
        'billing_change' => [
            'level' => 'medium',
            'change_keys' => ['plan', 'billing_email', 'card_last_four'],
        ],
    ],
],
```

An explicitly supplied risk level is never overridden by a heuristic.

## Custom Log Names

You can define your own log names and colors:

```php
'custom' => [
    [
        'log_name' => 'Security',
        'color' => 'danger',
    ],
],

'custom_events' => [
    'default_log_name' => 'Custom',
    'color' => 'primary',
],
```

## Activity Descriptions

Model lifecycle descriptions are built from translation lines, so they follow the application locale:

```php
'log.description' => ':model :event',
'log.description_by' => ':description by :user',
```

To change the wording globally without translating, register a callback. Returning `null` falls back to the built-in description:

```php
use MrAdder\FilamentLogger\Facades\FilamentLogger;

FilamentLogger::describeUsing(function ($subject, string $event, string $logName): ?string {
    return $subject instanceof \App\Models\Order
        ? "Order {$subject->reference} {$event}"
        : null;
});
```

## Search

The activity table includes a broad search box that scans multiple high-value fields to help investigations when you only have partial context. The search looks across:

- `description`
- `subject_type`
- `causer` name
- tags
- for viewers with the [`viewSensitiveData` ability](/security#searching-stored-values), the rest of the `properties` JSON, and `attribute_changes` on `spatie/laravel-activitylog` v5

Search integrates with existing filters and sorting — it's implemented as a table filter, so applying a search term will narrow results alongside any selected filters or sort order. It finds the term anywhere in a value, using SQL `LIKE`.

Search terms are matched literally, so a full class name such as `App\Models\User` works, and `%` and `_` are not wildcards.

Search ignores case, using `ILIKE` on Postgres. The exception is MySQL, which always compares JSON columns case-sensitively, so matches inside `properties` need the same case there.

### Speeding Up Search

Searching the `properties` JSON is the most expensive part of a broad search. On large activity tables you can leave it out:

```php
'search' => [
    'include_properties' => false,
],
```

On PostgreSQL you can add a search index instead, which covers `properties` too:

```bash
php artisan vendor:publish --tag=filament-logger-search-index
php artisan migrate
```

Searches with 2,000,000 activities:

| Search | PostgreSQL | PostgreSQL, with the index | MySQL | MySQL, without `properties` |
|---|---:|---:|---:|---:|
| Count, no matches | 1.2 s | 6 ms | 3.5 s | 664 ms |
| Count, 10,000 matches | 1.4 s | 44 ms | 3.8 s | 844 ms |
| Count, 71,000 matches | 1.4 s | 1.1 s | 3.5 s | 713 ms |

Before adding the index:

- It uses the `pg_trgm` extension. The migration enables it, which needs the `CREATE` privilege on the database. If your user does not have that, ask an administrator to run `create extension pg_trgm` first.
- It took about a third of the size of the table and 92 seconds to build in this test. Activities can still be recorded while it builds.
- It adds little to recording an activity: 3.5 ms instead of 3.4 ms each in this test.
- Terms of one or two characters cannot use it.
- It includes `properties` only if `include_properties` is on when the migration runs.

On other databases the migration does nothing. MySQL's full-text index was tested as an alternative and was slower than no index whenever the term matched something. There, leave out `properties` or filter by date as well.

If you need more advanced full-text search (language-aware stemming, ranking, or very large datasets), consider integrating a dedicated search engine (e.g., Meilisearch or Algolia) and adapting the filter's query logic.

## Performance

The `log_name` and `subject_type` filter dropdowns are built from `SELECT DISTINCT` over the activity table. That is a full scan, and it runs on every render of the activity list, so the results are cached:

```php
'performance' => [
    'cache_store' => null,          // null uses the default store
    'filter_options_cache_ttl' => 300,  // seconds; 0 disables caching
    'filter_options_limit' => 200,      // cap on distinct values pulled
],
```

A newly seen log name or subject type appears once the cache expires. To refresh it immediately — after a bulk import or a prune, for example — call:

```php
use MrAdder\FilamentLogger\Resources\ActivityResource\Support\ActivityResourceTableOptions;

ActivityResourceTableOptions::flushCache();
```

The package also ships two optional migrations for large audit trails. `filament-logger:install` publishes both:

- **Date indexes** on `created_at` and `(event, created_at)`. Spatie's own migration only indexes `log_name` and the subject/causer morphs, but the resource sorts by `created_at` on every page load.
- **A risk index** on the risk level inside `properties`, for the risk filter and the high-risk widget. It adds no column, and existing rows are covered.

If you installed an earlier version, publish them yourself:

```bash
php artisan vendor:publish --tag=filament-logger-migrations
php artisan migrate
```

Add both together. With only the date indexes, filtering by a risk level that few or no rows have can be slower than with no extra indexes.

Before adding the risk index:

- It needs MySQL 8.0.13 or later, PostgreSQL or SQLite. On MariaDB and older MySQL the migration does nothing.
- Creating an index can block writes to the table while it builds, so run it at a quiet time.
- On MySQL, a `risk` value longer than 255 characters can no longer be saved. The package's own levels are `low`, `medium` and `high`, so this only matters if you store something else there.

### Benchmark

Median query times with 2,000,000 activities spread over a year, 3% of them high risk. Measured with a warm cache on an Intel i9-14900K, with each database in Docker with 2 GB of buffer memory. Expect different numbers on your hardware; the comparison between columns is what matters.

**MySQL 8.4**

| Query | No extra indexes | Date indexes | Date and risk indexes |
|---|---:|---:|---:|
| Table: first page | 770 ms | 2.7 ms | 2.3 ms |
| Table: total count | 99 ms | 75 ms | 83 ms |
| Risk filter: first page | 732 ms | 2.9 ms | 2.6 ms |
| Risk filter: count | 614 ms | 504 ms | 74 ms |
| Risk filter: first page, no matches | 651 ms | 1.8 s | 1.1 ms |
| Search: count | 3.5 s | 3.5 s | 3.5 s |
| Search without properties: count | 713 ms | 713 ms | 713 ms |
| Widget: overview, 30 days | 3.9 s | 313 ms | 316 ms |
| Widget: trend, 30 days | 277 ms | 32 ms | 32 ms |
| Widget: high-risk actions, 30 days | 493 ms | 146 ms | 9.1 ms |
| Filter options: subject types | 0.9 ms | 1.7 ms | 0.8 ms |
| Export: first 500 rows | 1.1 s | 15 ms | 11 ms |
| Export: 500 rows from the middle | 987 ms | 12 ms | 11 ms |

**PostgreSQL 17**

| Query | No extra indexes | Date indexes | Date and risk indexes |
|---|---:|---:|---:|
| Table: first page | 95 ms | 3.5 ms | 4.6 ms |
| Table: total count | 29 ms | 32 ms | 32 ms |
| Risk filter: first page | 497 ms | 3.8 ms | 3.5 ms |
| Risk filter: count | 491 ms | 521 ms | 26 ms |
| Risk filter: first page, no matches | 494 ms | 1.5 s | 1.6 ms |
| Search: count | 1.4 s | 1.4 s | 1.4 s |
| Search without properties: count | 428 ms | 428 ms | 428 ms |
| Widget: overview, 30 days | 252 ms | 82 ms | 80 ms |
| Widget: trend, 30 days | 122 ms | 16 ms | 16 ms |
| Widget: high-risk actions, 30 days | 138 ms | 56 ms | 4.0 ms |
| Filter options: subject types | 105 ms | 102 ms | 103 ms |
| Export: first 500 rows | 156 ms | 12 ms | 13 ms |
| Export: 500 rows from the middle | 129 ms | 12 ms | 11 ms |

Text search reads every row whatever these indexes. See [Speeding Up Search](#speeding-up-search) for what helps.

Exports take about the same time per row however large they are, as long as the date indexes exist and the rows are sorted by date, which is the default. Sorting the table by another column before a very large export makes it slow down the further it goes.

To repeat the benchmark, clone the repository and run `php tests/Benchmark/activity-table.php`. It uses the test suite's database settings and **drops every table in that database first**.

## Export Authorization

Exports bypass table pagination, so they are gated separately from viewing the resource:

```php
'exports' => [
    'ability' => 'exportActivity',        // set to null to allow any viewer
    'manage_ability' => 'manageExportPresets',
],
```

Define the ability on your activity policy or as a gate. Without it the export actions are hidden, and calling the export methods directly returns a 403.

## Export Metadata

Exports generated by the package include a machine-readable metadata JSON blob in the response headers. The header name is `X-Activity-Export-Metadata` and contains context about the export such as when it was produced and which columns were included.

Example header contents:

```json
{
    "exported_at": "2026-05-26T12:00:00+00:00",
    "exported_by": 1,
    "exported_by_name": "alice@example.com",
    "columns": ["id", "description", "tags", "created_at"],
    "source": "MrAdder\\FilamentLogger\\Resources\\ActivityResource"
}
```

The applied filters are deliberately **not** in the header — they are unbounded in size and would push the response past the server's header limit. They are included in the in-file metadata instead. The header is dropped entirely if it would exceed 4 KB.

To embed metadata in the file itself, enable `exports.embed_metadata`. This changes the file shape, so it is opt-in:

- **CSV** gains a leading `#METADATA:{...}` comment line before the header row.
- **JSON** becomes an object, `{"metadata": {...}, "rows": [...]}`, instead of a bare array.

With `embed_metadata` disabled (the default), JSON exports remain a bare array.

## Queued Exports

Building a large export inside a request is slow and prone to timing out. With queued exports enabled, anything above a row threshold is handed to the queue and the user is told when the file is ready; smaller exports keep streaming straight back as a download.

```php
'exports' => [
    'queue' => [
        'enabled' => true,
        'threshold' => 5000,   // rows above which an export is queued; 0 always queues
        'connection' => null,
        'name' => null,
        'disk' => 'local',
        'path' => 'filament-logger/exports',
        'notify' => 'mail',   // 'mail' | 'database' | null
        'routes' => true,
        'route_prefix' => 'filament-logger',
        'route_middleware' => ['web', 'signed'],
        'link_minutes' => 1440,
        'retention_days' => 7,
    ],
],
```

With `enabled` set to `false` (the default) nothing changes: every export streams directly, exactly as before.

### How the user gets the file

`notify` controls the feedback:

- **`mail`** (default) — emails the requesting user a download link. Chosen as the default because it needs nothing beyond the mail configuration every Laravel app already has.
- **`database`** — a Filament in-panel notification with a Download action. Nicer inside the panel, but it uses Filament's database notifications, so the host application needs Laravel's `notifications` table:

  ```bash
  php artisan make:notifications-table   # or: php artisan notifications:table
  php artisan migrate
  ```

- **`null`** — no notification; the generated path is written to the log for you to serve yourself.

Either way, the user gets an immediate "Export queued" notification when they trigger it, so nothing looks broken while the job runs. If the job fails, the failure is reported back on the same channel rather than only reaching the log.

### Download security

Download links are signed and expire after `link_minutes`. The signature alone is not treated as sufficient authority — the controller also requires that:

- a user is authenticated,
- that user is the one the export was generated for (a forwarded link fails),
- the `exports.ability` gate passes,
- the resolved path stays inside that user's export directory.

Files are written to `{path}/{user id}/`, so one user's export is never reachable through another's link. Set `routes` to `false` to skip route registration entirely and serve the files from the disk yourself.

### Retention

Generated files stay on the disk until pruned. Schedule the cleanup command:

```php
Schedule::command('filament-logger:prune-exports')->daily();
```

```bash
php artisan filament-logger:prune-exports --days=7 --dry-run
```

### Filters

A queued export contains the same rows as the table the user requested it from. The active tab, the current tenant, every filter (including your own custom ones), and any selected export preset are captured when the export is requested and stored in the job, so the worker needs no panel or tenant context. Relative dates such as "Last 24 Hours" are measured from the request, not from when the job runs.

### CSV and spreadsheet formulas

Cell values beginning with `=`, `+`, `-`, or `@` are prefixed with a single quote before being written. Audit descriptions carry attacker-influenced text — a model label or a failed-login identifier — and without this a crafted value would execute as a formula when the export is opened in Excel, LibreOffice, or Google Sheets.

## Export Presets

You can define reusable export presets that include a set of columns and optional saved filters. There are two ways to provide presets:

- Config-defined presets: add entries to `filament-logger.exports.presets` in your app config. These are available out of the box without database migrations.
- DB-backed presets: enable `filament-logger.exports.db_presets_enabled`, then publish and run the package migrations to create the `export_presets` table:

  ```bash
  php artisan vendor:publish --tag=filament-logger-migrations
  php artisan migrate
  ```

  Then register the management resource in the panel that should administer them — it is not registered automatically:

  ```php
  use MrAdder\FilamentLogger\Resources\ExportPresetResource;

  return $panel->resources([
      config('filament-logger.activity_resource'),
      ExportPresetResource::class,
  ]);
  ```

  DB presets can then be created from the UI by users holding the `exports.manage_ability` ability. The resource works on Filament 3, 4, and 5.

Presets can be used from the activity list page via the "Export (preset)" actions. When exporting with a preset the exporter will use the preset's `columns` and apply the preset's filters to the query. The export response will include the same `X-Activity-Export-Metadata` header described above and will include a `preset` field referencing the preset key.

