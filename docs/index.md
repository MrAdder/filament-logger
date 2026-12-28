---
layout: home

hero:
  name: Filament Logger
  text: Audit visibility for Filament admin panels
  tagline: Track resource changes, auth events, alerts, dashboards, exports, and custom audit activity from one searchable interface.
  actions:
    - theme: brand
      text: Get Started
      link: /installation
    - theme: alt
      text: Review the UI
      link: /activity-review
    - theme: alt
      text: View on GitHub
      link: https://github.com/MrAdder/filament-logger

features:
  - title: Audit Everything Important
    details: Capture resource activity, model lifecycle changes, auth events, notifications, and custom domain events without building your own review layer.
  - title: Review Faster
    details: Use search, saved tabs, date presets, structured diffs, exports, and dashboards to investigate incidents or support requests quickly.
  - title: Ship Safer Defaults
    details: Start with strict authorization, redaction, anonymized IP logging, retention controls, and alert hooks for high-risk events.
---

# Documentation

This site contains the package guides that power setup, security review, audit workflows, and project direction.

![Filament Logger package card](/art/package-card.png)

## Guides

- [Installation and Setup](installation.md)
- [Security and Authorization](security.md)
- [Configuration Guide](configuration.md)
- [Activity Review UI](activity-review.md)
- [Custom Events and Alerts](custom-events.md)
- [Recipes](recipes.md)
- [Extending](extending.md)
- [Roadmap](roadmap.md)

## Suggested Reading Order

1. Start with [Installation and Setup](installation.md).
2. Review [Security and Authorization](security.md) before enabling the resource in production.
3. Use [Configuration Guide](configuration.md) to tailor logging behavior, and its [Performance](configuration.md#performance) section if your activity table is large.
4. Use [Activity Review UI](activity-review.md) for exports, dashboards, filters, and pruning.
5. Use [Custom Events and Alerts](custom-events.md) for domain-specific events and notifications.
6. Use [Recipes](recipes.md) for end-to-end multi-panel, tenancy, alert, and custom event setups.
7. Use [Extending](extending.md) when you need to tailor the resource beyond configuration.
8. Use [Roadmap](roadmap.md) to see what is planned for the `1.x` series.
