# TODO

This backlog is focused on improvements that can land during the `1.x` series without requiring a breaking release. Everything on the previous list shipped by `v1.11.0`; the [roadmap](docs/roadmap.md) records what was delivered.

Sections are in rough order of priority.

## Fix first

- [ ] Make playbook and dashboard drill-down links filter the list on Filament 4 and 5. They use `activeTab` and `tableFilters`, which Filament renamed to `tab` and `filters`, so they open the unfiltered list.
- [ ] Add browser tests that follow those links on every supported Filament version.

## Finding activity

- [ ] Add filters for the event and for the user who did it.
- [ ] Add a from/to date range filter. Today you can pick one day or a preset.
- [ ] Make the single-date filter able to use the `created_at` index.
- [ ] Link an activity to the record it is about and to the user who did it.
- [ ] Add a "History" relation manager or action that shows a record's activity on its own resource page.

## Audit coverage

- [ ] Log relation changes: attach, detach and sync, such as roles and permissions assigned through a pivot table.
- [ ] Record who exported the activity log, and optionally who viewed an entry.
- [ ] Store request context: request id, URL, panel, and the real user behind an impersonated session.
- [ ] Group activities that came from the same request.

## Trust and retention

- [ ] Archive activities to a file or disk before pruning them.
- [ ] Prune in batches, so clearing a large table does not hold one long delete.
- [ ] Add optional tamper evidence, such as a hash chain with a verify command.
- [ ] Restore a record's old values from an activity, behind its own ability.

## Exports and alerts

- [ ] Schedule exports and send them by email.
- [ ] Add XLSX exports.
- [ ] Keep a history of sent and failed alerts.
- [ ] Add a Microsoft Teams alert channel.

## Panel setup

- [ ] Add a Filament plugin class, `FilamentLoggerPlugin::make()`, with settings per panel.

## Performance

- [ ] Cache dashboard widget results for a short time.
- [ ] Offer pagination without a total count for very large tables.
- [ ] Speed up searching `properties` on MySQL. It still scans the table.

## Translations and accessibility

- [ ] Translate the remaining hardcoded text in the detail view, and the default tab labels.
- [ ] Have native speakers review the translations ([#27](https://github.com/MrAdder/filament-logger/issues/27)).
- [ ] Raise the contrast of property names in dark mode on the detail page.

## Quality

- [ ] Run the test suite on MariaDB in CI.
- [ ] Write the `v2.0.0` plan: which Filament and Activitylog versions to drop, and what that lets us remove.
