<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Instellingen',
    'nav.log.label' => 'Activiteitenlog',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Exportvoorinstellingen',
    'resource.label.export_preset' => 'Exportvoorinstelling',
    'resource.label.export_presets' => 'Exportvoorinstellingen',
    'resource.label.log' => 'Activiteiten log',
    'resource.label.logs' => 'Activiteiten logs',
    'resource.label.user' => 'Gebruiker',
    'resource.label.subject' => 'Onderwerp',
    'resource.label.subject_type' => 'Onderwerp type',
    'resource.label.description' => 'Beschrijving',
    'resource.label.type' => 'Type',
    'resource.label.event' => 'Gebeurtenis',
    'resource.label.logged_at' => 'Gelogd op',
    'resource.label.search' => 'Zoeken',
    'resource.placeholder.search' => 'Zoek op beschrijving, onderwerp, gebruiker of tags',
    'resource.label.properties' => 'Eigenschappen',
    'resource.label.old' => 'Oud',
    'resource.label.new' => 'Nieuw',
    'resource.label.old_value' => 'Oude waarde',
    'resource.label.new_value' => 'Nieuwe waarde',
    'resource.label.properties_hint' => 'Kan sleutel of waarde zijn',
    'resource.label.old_attributes' => 'Oude attribuut of waarde: ',
    'resource.label.new_attributes' => 'Nieuwe attribuut of waarde: ',
    'resource.label.changes' => 'Wijzigingen',
    'resource.label.risk' => 'Risico',
    'resource.label.date_preset' => 'Vooraf ingestelde periode',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Zelfde waarde voor en na: :count',
    'diff.omitted' => 'Niet getoonde velden: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Hoog',
    'risk.medium' => 'Gemiddeld',
    'risk.low' => 'Laag',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Playbooks',
    'action.export' => 'Exporteren',
    'action.export_csv' => 'CSV exporteren',
    'action.export_json' => 'JSON exporteren',
    'action.export_csv_preset' => 'CSV exporteren (voorinstelling)',
    'action.export_json_preset' => 'JSON exporteren (voorinstelling)',
    'action.save_export_preset' => 'Exportvoorinstelling opslaan',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Voorinstelling',
    'field.key' => 'Sleutel',
    'field.label' => 'Label',
    'field.icon' => 'Pictogram',
    'field.columns' => 'Kolommen',
    'field.created' => 'Aangemaakt',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Export in wachtrij geplaatst',
    'export.queued_body' => 'Je export wordt gemaakt. Je krijgt een melding zodra deze klaar is.',
    'export.ready_title' => 'Je activiteitenexport is klaar',
    'export.ready_body' => ':rows rijen geëxporteerd.',
    'export.failed_title' => 'Activiteitenexport mislukt',
    'export.failed_body' => 'De export kon niet worden gemaakt. Bekijk het applicatielogboek voor details.',
    'export.download' => 'Downloaden',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Activiteitenoverzicht',
    'widget.overview.total' => 'Totale activiteit',
    'widget.overview.total_description' => 'Laatste :days dagen',
    'widget.overview.high_risk' => 'Hoog risico',
    'widget.overview.high_risk_description' => 'Acties met hoog risico gedetecteerd',
    'widget.overview.failed_logins' => 'Mislukte aanmeldingen',
    'widget.overview.failed_logins_description' => 'Authenticatiefouten',
    'widget.overview.unique_actors' => 'Unieke gebruikers',
    'widget.overview.unique_actors_description' => 'Aantal verschillende veroorzakers',
    'widget.trend.heading' => 'Activiteitentrend',
    'widget.high_risk.heading' => 'Acties met hoog risico',
    'widget.top_events.heading' => 'Meest voorkomende gebeurtenissen',
    'widget.top_users.heading' => 'Actiefste gebruikers',
];
