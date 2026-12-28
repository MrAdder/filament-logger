<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Nastavení',
    'nav.log.label' => 'Záznam aktivit',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Předvolby exportu',
    'resource.label.export_preset' => 'Předvolba exportu',
    'resource.label.export_presets' => 'Předvolby exportu',
    'resource.label.log' => 'Záznam aktivit',
    'resource.label.logs' => 'Záznamy aktivit',
    'resource.label.user' => 'Uživatel',
    'resource.label.subject' => 'Subjekt',
    'resource.label.subject_type' => 'Typ subjektu',
    'resource.label.description' => 'Popis',
    'resource.label.type' => 'Typ',
    'resource.label.event' => 'Událost',
    'resource.label.logged_at' => 'Zaznamenáno v',
    'resource.label.search' => 'Hledat',
    'resource.placeholder.search' => 'Hledat v popisu, subjektu, uživateli nebo štítcích',
    'resource.label.properties' => 'Vlastnosti',
    'resource.label.old' => 'Původní',
    'resource.label.new' => 'Nové',
    'resource.label.old_value' => 'Původní hodnota',
    'resource.label.new_value' => 'Nová hodnota',
    'resource.label.properties_hint' => 'Může být klíč nebo hodnota',
    'resource.label.old_attributes' => 'Původní atribut nebo hodnota: ',
    'resource.label.new_attributes' => 'Nový atribut nebo hodnota: ',
    'resource.label.changes' => 'Změny',
    'resource.label.risk' => 'Riziko',
    'resource.label.date_preset' => 'Předvolba období',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Stejná hodnota před změnou i po ní: :count',
    'diff.omitted' => 'Nezobrazená pole: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Vysoké',
    'risk.medium' => 'Střední',
    'risk.low' => 'Nízké',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Scénáře kontroly',
    'action.export' => 'Exportovat',
    'action.export_csv' => 'Exportovat CSV',
    'action.export_json' => 'Exportovat JSON',
    'action.export_csv_preset' => 'Exportovat CSV (předvolba)',
    'action.export_json_preset' => 'Exportovat JSON (předvolba)',
    'action.save_export_preset' => 'Uložit předvolbu exportu',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Předvolba',
    'field.key' => 'Klíč',
    'field.label' => 'Popisek',
    'field.icon' => 'Ikona',
    'field.columns' => 'Sloupce',
    'field.created' => 'Vytvořeno',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Export zařazen do fronty',
    'export.queued_body' => 'Váš export se připravuje. Až bude hotový, dostanete oznámení.',
    'export.ready_title' => 'Váš export aktivit je připraven',
    'export.ready_body' => 'Počet exportovaných řádků: :rows.',
    'export.failed_title' => 'Export aktivit se nezdařil',
    'export.failed_body' => 'Export se nepodařilo vytvořit. Podrobnosti najdete v logu aplikace.',
    'export.download' => 'Stáhnout',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Přehled aktivit',
    'widget.overview.total' => 'Celkem aktivit',
    'widget.overview.total_description' => 'Počet posledních dní: :days',
    'widget.overview.high_risk' => 'Vysoké riziko',
    'widget.overview.high_risk_description' => 'Zjištěné vysoce rizikové akce',
    'widget.overview.failed_logins' => 'Neúspěšná přihlášení',
    'widget.overview.failed_logins_description' => 'Selhání ověření',
    'widget.overview.unique_actors' => 'Unikátní původci',
    'widget.overview.unique_actors_description' => 'Počet různých zaznamenaných původců',
    'widget.trend.heading' => 'Vývoj aktivit',
    'widget.high_risk.heading' => 'Vysoce rizikové akce',
    'widget.top_events.heading' => 'Nejčastější události',
    'widget.top_users.heading' => 'Nejaktivnější uživatelé',
];
