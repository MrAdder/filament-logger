<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Nastavenia',
    'nav.log.label' => 'Záznam aktivity',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Predvoľby exportu',
    'resource.label.export_preset' => 'Predvoľba exportu',
    'resource.label.export_presets' => 'Predvoľby exportu',
    'resource.label.log' => 'Záznam aktivity',
    'resource.label.logs' => 'Záznamy aktivity',
    'resource.label.user' => 'Používateľ',
    'resource.label.subject' => 'Predmet',
    'resource.label.subject_type' => 'Typ predmetu',
    'resource.label.description' => 'Popis',
    'resource.label.type' => 'Typ',
    'resource.label.event' => 'Udalosť',
    'resource.label.logged_at' => 'Zaznamenané',
    'resource.label.search' => 'Hľadať',
    'resource.placeholder.search' => 'Hľadať v popise, predmete, používateľovi alebo štítkoch',
    'resource.label.properties' => 'Vlastnosti',
    'resource.label.old' => 'Starý',
    'resource.label.new' => 'Nový',
    'resource.label.old_value' => 'Stará hodnota',
    'resource.label.new_value' => 'Nová hodnota',
    'resource.label.properties_hint' => 'Môže byť kľúč alebo hodnota',
    'resource.label.old_attributes' => 'Starý atribút alebo hodnota: ',
    'resource.label.new_attributes' => 'Nový atribút alebo hodnota: ',
    'resource.label.changes' => 'Zmeny',
    'resource.label.risk' => 'Riziko',
    'resource.label.date_preset' => 'Predvoľba obdobia',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Rovnaká hodnota pred zmenou aj po nej: :count',
    'diff.omitted' => 'Nezobrazené polia: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Vysoké',
    'risk.medium' => 'Stredné',
    'risk.low' => 'Nízke',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Scenáre kontroly',
    'action.export' => 'Exportovať',
    'action.export_csv' => 'Exportovať CSV',
    'action.export_json' => 'Exportovať JSON',
    'action.export_csv_preset' => 'Exportovať CSV (predvoľba)',
    'action.export_json_preset' => 'Exportovať JSON (predvoľba)',
    'action.save_export_preset' => 'Uložiť predvoľbu exportu',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Predvoľba',
    'field.key' => 'Kľúč',
    'field.label' => 'Menovka',
    'field.icon' => 'Ikona',
    'field.columns' => 'Stĺpce',
    'field.created' => 'Vytvorené',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Export zaradený do frontu',
    'export.queued_body' => 'Váš export sa pripravuje. Keď bude hotový, dostanete upozornenie.',
    'export.ready_title' => 'Váš export aktivity je pripravený',
    'export.ready_body' => 'Počet exportovaných riadkov: :rows.',
    'export.failed_title' => 'Export aktivity zlyhal',
    'export.failed_body' => 'Export sa nepodarilo vytvoriť. Podrobnosti nájdete v logu aplikácie.',
    'export.download' => 'Stiahnuť',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Prehľad aktivity',
    'widget.overview.total' => 'Celková aktivita',
    'widget.overview.total_description' => 'Počet posledných dní: :days',
    'widget.overview.high_risk' => 'Vysoké riziko',
    'widget.overview.high_risk_description' => 'Zistené vysoko rizikové akcie',
    'widget.overview.failed_logins' => 'Neúspešné prihlásenia',
    'widget.overview.failed_logins_description' => 'Zlyhania overenia',
    'widget.overview.unique_actors' => 'Jedineční pôvodcovia',
    'widget.overview.unique_actors_description' => 'Počet rôznych zaznamenaných pôvodcov',
    'widget.trend.heading' => 'Vývoj aktivity',
    'widget.high_risk.heading' => 'Vysoko rizikové akcie',
    'widget.top_events.heading' => 'Najčastejšie udalosti',
    'widget.top_users.heading' => 'Najaktívnejší používatelia',
];
