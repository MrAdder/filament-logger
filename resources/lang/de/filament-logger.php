<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Einstellungen',
    'nav.log.label' => 'Aktivitätslog',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Exportvorlagen',
    'resource.label.export_preset' => 'Exportvorlage',
    'resource.label.export_presets' => 'Exportvorlagen',
    'resource.label.log' => 'Aktivitätslog',
    'resource.label.logs' => 'Aktivitätslog',
    'resource.label.user' => 'Nutzer',
    'resource.label.subject' => 'Thema',
    'resource.label.subject_type' => 'Thematyp',
    'resource.label.description' => 'Beschreibung',
    'resource.label.type' => 'Typ',
    'resource.label.event' => 'Event',
    'resource.label.logged_at' => 'Protokolliert am',
    'resource.label.search' => 'Suche',
    'resource.placeholder.search' => 'Beschreibung, Thema, Nutzer oder Tags durchsuchen',
    'resource.label.properties' => 'Eigenschaften',
    'resource.label.old' => 'Alt',
    'resource.label.new' => 'Neu',
    'resource.label.old_value' => 'Alter Wert',
    'resource.label.new_value' => 'Neuer Wert',
    'resource.label.properties_hint' => 'Kann Schlüssel oder Wert sein',
    'resource.label.old_attributes' => 'Altes Attribut oder alter Wert: ',
    'resource.label.new_attributes' => 'Neues Attribut oder neuer Wert: ',
    'resource.label.changes' => 'Änderungen',
    'resource.label.risk' => 'Risiko',
    'resource.label.date_preset' => 'Zeitraumvorlage',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Gleicher Wert vorher und nachher: :count',
    'diff.omitted' => 'Nicht angezeigte Felder: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Hoch',
    'risk.medium' => 'Mittel',
    'risk.low' => 'Niedrig',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Playbooks',
    'action.export' => 'Exportieren',
    'action.export_csv' => 'CSV exportieren',
    'action.export_json' => 'JSON exportieren',
    'action.export_csv_preset' => 'CSV exportieren (Vorlage)',
    'action.export_json_preset' => 'JSON exportieren (Vorlage)',
    'action.save_export_preset' => 'Exportvorlage speichern',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Vorlage',
    'field.key' => 'Schlüssel',
    'field.label' => 'Bezeichnung',
    'field.icon' => 'Symbol',
    'field.columns' => 'Spalten',
    'field.created' => 'Erstellt',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Export in Warteschlange',
    'export.queued_body' => 'Dein Export wird erstellt. Du wirst benachrichtigt, sobald er fertig ist.',
    'export.ready_title' => 'Dein Aktivitätsexport ist fertig',
    'export.ready_body' => ':rows Zeilen exportiert.',
    'export.failed_title' => 'Aktivitätsexport fehlgeschlagen',
    'export.failed_body' => 'Der Export konnte nicht erstellt werden. Details stehen im Anwendungslog.',
    'export.download' => 'Herunterladen',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Aktivitätsübersicht',
    'widget.overview.total' => 'Aktivitäten gesamt',
    'widget.overview.total_description' => 'Letzte :days Tage',
    'widget.overview.high_risk' => 'Hohes Risiko',
    'widget.overview.high_risk_description' => 'Erkannte Aktionen mit hohem Risiko',
    'widget.overview.failed_logins' => 'Fehlgeschlagene Anmeldungen',
    'widget.overview.failed_logins_description' => 'Authentifizierungsfehler',
    'widget.overview.unique_actors' => 'Verschiedene Akteure',
    'widget.overview.unique_actors_description' => 'Anzahl unterschiedlicher Verursacher',
    'widget.trend.heading' => 'Aktivitätsverlauf',
    'widget.high_risk.heading' => 'Aktionen mit hohem Risiko',
    'widget.top_events.heading' => 'Häufigste Events',
    'widget.top_users.heading' => 'Aktivste Nutzer',
];
