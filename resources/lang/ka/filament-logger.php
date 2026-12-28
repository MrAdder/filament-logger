<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'პარამეტრები',
    'nav.log.label' => 'საქმიანობის ჟურნალი',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'ექსპორტის შაბლონები',
    'resource.label.export_preset' => 'ექსპორტის შაბლონი',
    'resource.label.export_presets' => 'ექსპორტის შაბლონები',
    'resource.label.log' => 'საქმიანობის ჟურნალი',
    'resource.label.logs' => 'საქმიანობის ჟურნალი',
    'resource.label.user' => 'მომხმარებელი',
    'resource.label.subject' => 'საგანი',
    'resource.label.subject_type' => 'საგნის ტიპი',
    'resource.label.description' => 'აღწერილობა',
    'resource.label.type' => 'ტიპი',
    'resource.label.event' => 'ქმედება',
    'resource.label.logged_at' => 'ავტორიზირებული როგორც',
    'resource.label.search' => 'ძიება',
    'resource.placeholder.search' => 'ძიება აღწერილობით, საგნით, მომხმარებლით ან ტეგებით',
    'resource.label.properties' => 'Თვისებები',
    'resource.label.old' => 'ძველი',
    'resource.label.new' => 'ახალი',
    'resource.label.old_value' => 'ძველი მნიშვნელობა',
    'resource.label.new_value' => 'ახალი მნიშვნელობა',
    'resource.label.properties_hint' => 'შეიძლება იყოს გასაღები ან მნიშვნელობა',
    'resource.label.old_attributes' => 'ძველი ატრიბუტი ან მნიშვნელობა: ',
    'resource.label.new_attributes' => 'ახალი ატრიბუტი ან მნიშვნელობა: ',
    'resource.label.changes' => 'ცვლილებები',
    'resource.label.risk' => 'რისკი',
    'resource.label.date_preset' => 'მზა პერიოდი',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'იგივე მნიშვნელობა ცვლილებამდე და შემდეგ: :count',
    'diff.omitted' => 'არანაჩვენები ველები: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'მაღალი',
    'risk.medium' => 'საშუალო',
    'risk.low' => 'დაბალი',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'შემოწმების სახელმძღვანელოები',
    'action.export' => 'ექსპორტი',
    'action.export_csv' => 'CSV ექსპორტი',
    'action.export_json' => 'JSON ექსპორტი',
    'action.export_csv_preset' => 'CSV ექსპორტი (შაბლონი)',
    'action.export_json_preset' => 'JSON ექსპორტი (შაბლონი)',
    'action.save_export_preset' => 'ექსპორტის შაბლონის შენახვა',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'შაბლონი',
    'field.key' => 'გასაღები',
    'field.label' => 'სახელწოდება',
    'field.icon' => 'ხატულა',
    'field.columns' => 'სვეტები',
    'field.created' => 'შექმნის თარიღი',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'ექსპორტი რიგში ჩადგა',
    'export.queued_body' => 'თქვენი ექსპორტი მზადდება. შეტყობინებას მიიღებთ, როცა მზად იქნება.',
    'export.ready_title' => 'თქვენი საქმიანობის ექსპორტი მზადაა',
    'export.ready_body' => 'ექსპორტირებული სტრიქონები: :rows.',
    'export.failed_title' => 'საქმიანობის ექსპორტი ვერ შესრულდა',
    'export.failed_body' => 'ექსპორტის შექმნა ვერ მოხერხდა. დეტალებისთვის იხილეთ აპლიკაციის ჟურნალი.',
    'export.download' => 'ჩამოტვირთვა',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'საქმიანობის მიმოხილვა',
    'widget.overview.total' => 'სულ საქმიანობა',
    'widget.overview.total_description' => 'ბოლო :days დღე',
    'widget.overview.high_risk' => 'მაღალი რისკი',
    'widget.overview.high_risk_description' => 'აღმოჩენილი მაღალი რისკის ქმედებები',
    'widget.overview.failed_logins' => 'წარუმატებელი შესვლები',
    'widget.overview.failed_logins_description' => 'ავტორიზაციის შეცდომები',
    'widget.overview.unique_actors' => 'უნიკალური შემსრულებლები',
    'widget.overview.unique_actors_description' => 'სხვადასხვა შემსრულებლის რაოდენობა',
    'widget.trend.heading' => 'საქმიანობის დინამიკა',
    'widget.high_risk.heading' => 'მაღალი რისკის ქმედებები',
    'widget.top_events.heading' => 'ყველაზე ხშირი ქმედებები',
    'widget.top_users.heading' => 'ყველაზე აქტიური მომხმარებლები',
];
