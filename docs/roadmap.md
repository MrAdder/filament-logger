# Roadmap

This page shows what Filament Logger has delivered since `v1.0.0` and what is planned next.

The goal for the `1.x` series is to keep improvements additive and stable while expanding the package's value for audit review, alerting, exports, and extensibility.

> Plans can evolve as feedback comes in, but breaking changes are intended to be reserved for `v2.0.0`.

## Roadmap themes

- Improve the day-to-day audit review experience.
- Expand operational value through exports, alerts, and integrations.
- Strengthen extensibility without destabilizing the public API.
- Keep documentation, testing, and release quality aligned with a stable `1.x` package.

## Planned

Themes are in rough order of priority. They are not tied to version numbers or dates, and the [full backlog](https://github.com/MrAdder/filament-logger/blob/main/TODO.md) breaks them into tasks.

| Theme | What it adds |
| --- | --- |
| Working review links | Playbooks and dashboard links that filter the list on Filament 4 and 5 |
| Finding activity | Filters for event, user and date range, links to the record and user, and a history view on any resource |
| Audit coverage | Relation changes such as role assignments, a record of who exported the log, and request context |
| Trust and retention | Archiving before pruning, batched pruning, tamper evidence, and restoring old values |
| Exports and alerts | Scheduled exports, XLSX, alert history, and Microsoft Teams |
| Panel setup | A Filament plugin class with settings per panel |
| Scale | Cached widgets, pagination without a total count, and faster property search on MySQL |
| Translations and accessibility | Native review, the last untranslated text, and better dark mode contrast |

## Delivered

### Foundation and confidence

- Support matrix for PHP, Laravel, and Filament versions.
- Issue templates for bug reports, feature requests, and maintenance.
- Laravel Pint with a CI style gate, and PHPStan raised to level 6.
- A dedicated PHPStan run for the Filament 3 compatibility shims.
- Expanded coverage across filters, widgets, exports, alerts, and the dashboard.

### Exports and operations

- Export metadata carrying filter and date-range context.
- Reusable export presets and saved column sets, in config or the database.
- Queued exports for large datasets, with notification and retention.
- A dedicated export ability, and CSV formula neutralisation.

### Alerts and integrations

- A generic webhook channel alongside mail, Slack, and Discord.
- Per-rule title and message templates.
- Digest alerts, released by a scheduled command or opportunistically.
- Additional risk heuristics for permission, credential, two-factor, and account status changes.
- Queued alert delivery so webhooks cannot block the audited action.

### Extensibility

- Display hooks for subject labels, causer labels, table columns, and detail entries.
- Extension points for review tabs, dashboard widgets, and filters.
- Programmatic alert rule registration.
- End-to-end examples for multi-panel, tenancy, alerts, and custom events.

### Activity review

- Search across description, subject, causer, and properties, including tags.
- More built-in saved filter presets.
- Diffs that show changed fields first and highlight the lines that differ in large values.
- Interface text translated into 19 languages besides English. Native review is still welcome.

### Scale

- Optional date, risk and PostgreSQL search indexes.
- Cached filter options, and faster search by user name and subject type.
- Exports that stay fast on large tables.
- A repeatable benchmark against 2,000,000 activities.
- Clearer dry-run summaries for pruning.

## Suggest something

To propose a feature or say which of these matters to you, open an issue:

- [View open issues](https://github.com/MrAdder/filament-logger/issues)

## Versioning promise

The `1.x` series is intended for backward-compatible improvements.

- New features and integrations may be added in minor releases.
- Fixes and maintenance updates may be added in patch releases.
- Breaking changes are expected to be reserved for `v2.0.0`.

## Out of scope for 1.x

These kinds of changes are better reserved for `v2.0.0` unless a strong compatibility path is found:

- Breaking configuration changes.
- Renaming or removing established public classes, methods, or extension points.
- Behavioral changes that would require existing consumers to rewrite integrations or panel setup.
