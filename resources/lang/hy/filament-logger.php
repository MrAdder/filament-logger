<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Կարգավորումներ',
    'nav.log.label' => 'Գործողությունների մատյան',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Արտահանման կաղապարներ',
    'resource.label.export_preset' => 'Արտահանման կաղապար',
    'resource.label.export_presets' => 'Արտահանման կաղապարներ',
    'resource.label.log' => 'Գործողությունների մատյան',
    'resource.label.logs' => 'Գործողությունների մատյաններ',
    'resource.label.user' => 'Օգտագործող',
    'resource.label.subject' => 'Սուբյեկտ',
    'resource.label.subject_type' => 'Սուբյեկտի տեսակ',
    'resource.label.description' => 'Նկարագրություն',
    'resource.label.type' => 'Տեսակ',
    'resource.label.event' => 'Իրադարձություն',
    'resource.label.logged_at' => 'Գրանցման ամսաթիվ',
    'resource.label.search' => 'Որոնում',
    'resource.placeholder.search' => 'Որոնել ըստ նկարագրության, սուբյեկտի, օգտագործողի կամ պիտակների',
    'resource.label.properties' => 'Հատկություններ',
    'resource.label.old' => 'Հին',
    'resource.label.new' => 'Նոր',
    'resource.label.old_value' => 'Հին արժեք',
    'resource.label.new_value' => 'Նոր արժեք',
    'resource.label.properties_hint' => 'Կարող է լինել բանալի կամ արժեք',
    'resource.label.old_attributes' => 'Հին հատկանիշ կամ արժեք՝',
    'resource.label.new_attributes' => 'Նոր հատկանիշ կամ արժեք՝',
    'resource.label.changes' => 'Փոփոխություններ',
    'resource.label.risk' => 'Ռիսկ',
    'resource.label.date_preset' => 'Պատրաստի ժամանակահատված',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Նույն արժեքը փոփոխությունից առաջ և հետո՝ :count',
    'diff.omitted' => 'Չցուցադրված դաշտեր՝ :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Բարձր',
    'risk.medium' => 'Միջին',
    'risk.low' => 'Ցածր',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Ստուգման ուղեցույցներ',
    'action.export' => 'Արտահանել',
    'action.export_csv' => 'Արտահանել CSV',
    'action.export_json' => 'Արտահանել JSON',
    'action.export_csv_preset' => 'Արտահանել CSV (կաղապար)',
    'action.export_json_preset' => 'Արտահանել JSON (կաղապար)',
    'action.save_export_preset' => 'Պահպանել արտահանման կաղապարը',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Կաղապար',
    'field.key' => 'Բանալի',
    'field.label' => 'Պիտակ',
    'field.icon' => 'Պատկերակ',
    'field.columns' => 'Սյունակներ',
    'field.created' => 'Ստեղծվել է',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Արտահանումը հերթագրված է',
    'export.queued_body' => 'Ձեր արտահանումը պատրաստվում է։ Դուք ծանուցում կստանաք, երբ այն պատրաստ լինի։',
    'export.ready_title' => 'Գործողությունների արտահանումը պատրաստ է',
    'export.ready_body' => 'Արտահանված տողեր՝ :rows։',
    'export.failed_title' => 'Գործողությունների արտահանումը ձախողվեց',
    'export.failed_body' => 'Չհաջողվեց ստեղծել արտահանումը։ Մանրամասների համար ստուգեք հավելվածի մատյանը։',
    'export.download' => 'Ներբեռնել',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Գործողությունների ամփոփում',
    'widget.overview.total' => 'Ընդհանուր գործողություններ',
    'widget.overview.total_description' => 'Վերջին :days օրը',
    'widget.overview.high_risk' => 'Բարձր ռիսկ',
    'widget.overview.high_risk_description' => 'Հայտնաբերված բարձր ռիսկի գործողություններ',
    'widget.overview.failed_logins' => 'Ձախողված մուտքեր',
    'widget.overview.failed_logins_description' => 'Նույնականացման ձախողումներ',
    'widget.overview.unique_actors' => 'Եզակի կատարողներ',
    'widget.overview.unique_actors_description' => 'Գրանցված տարբեր կատարողների թիվը',
    'widget.trend.heading' => 'Գործողությունների միտում',
    'widget.high_risk.heading' => 'Բարձր ռիսկի գործողություններ',
    'widget.top_events.heading' => 'Ամենահաճախ իրադարձություններ',
    'widget.top_users.heading' => 'Ամենաակտիվ օգտագործողներ',
];
