<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Ustawienia',
    'nav.log.label' => 'Dziennik aktywności',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Szablony eksportu',
    'resource.label.export_preset' => 'Szablon eksportu',
    'resource.label.export_presets' => 'Szablony eksportu',
    'resource.label.log' => 'Log aktywności',
    'resource.label.logs' => 'Logi aktywności',
    'resource.label.user' => 'Użytkownik',
    'resource.label.subject' => 'Obiekt',
    'resource.label.subject_type' => 'Typ obiektu',
    'resource.label.description' => 'Opis',
    'resource.label.type' => 'Typ',
    'resource.label.event' => 'Wydarzenie',
    'resource.label.logged_at' => 'Zaobserwowano',
    'resource.label.search' => 'Szukaj',
    'resource.placeholder.search' => 'Szukaj w opisie, obiekcie, użytkowniku lub tagach',
    'resource.label.properties' => 'Właściwości',
    'resource.label.old' => 'Stary',
    'resource.label.new' => 'Nowy',
    'resource.label.old_value' => 'Stara wartość',
    'resource.label.new_value' => 'Nowa wartość',
    'resource.label.properties_hint' => 'Może być klucz lub wartość',
    'resource.label.old_attributes' => 'Stary atrybut lub wartość: ',
    'resource.label.new_attributes' => 'Nowy atrybut lub wartość: ',
    'resource.label.changes' => 'Zmiany',
    'resource.label.risk' => 'Ryzyko',
    'resource.label.date_preset' => 'Predefiniowany okres',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Ta sama wartość przed i po: :count',
    'diff.omitted' => 'Niewyświetlone pola: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Wysokie',
    'risk.medium' => 'Średnie',
    'risk.low' => 'Niskie',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Scenariusze przeglądu',
    'action.export' => 'Eksportuj',
    'action.export_csv' => 'Eksportuj CSV',
    'action.export_json' => 'Eksportuj JSON',
    'action.export_csv_preset' => 'Eksportuj CSV (szablon)',
    'action.export_json_preset' => 'Eksportuj JSON (szablon)',
    'action.save_export_preset' => 'Zapisz szablon eksportu',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Szablon',
    'field.key' => 'Klucz',
    'field.label' => 'Etykieta',
    'field.icon' => 'Ikona',
    'field.columns' => 'Kolumny',
    'field.created' => 'Utworzono',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Eksport dodany do kolejki',
    'export.queued_body' => 'Eksport jest generowany. Otrzymasz powiadomienie, gdy będzie gotowy.',
    'export.ready_title' => 'Eksport aktywności jest gotowy',
    'export.ready_body' => 'Liczba wyeksportowanych wierszy: :rows.',
    'export.failed_title' => 'Eksport aktywności nie powiódł się',
    'export.failed_body' => 'Nie udało się wygenerować eksportu. Szczegóły znajdziesz w logu aplikacji.',
    'export.download' => 'Pobierz',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Przegląd aktywności',
    'widget.overview.total' => 'Łączna aktywność',
    'widget.overview.total_description' => 'Liczba ostatnich dni: :days',
    'widget.overview.high_risk' => 'Wysokie ryzyko',
    'widget.overview.high_risk_description' => 'Wykryte działania wysokiego ryzyka',
    'widget.overview.failed_logins' => 'Nieudane logowania',
    'widget.overview.failed_logins_description' => 'Błędy uwierzytelniania',
    'widget.overview.unique_actors' => 'Unikalni sprawcy',
    'widget.overview.unique_actors_description' => 'Liczba różnych zarejestrowanych sprawców',
    'widget.trend.heading' => 'Trend aktywności',
    'widget.high_risk.heading' => 'Działania wysokiego ryzyka',
    'widget.top_events.heading' => 'Najczęstsze wydarzenia',
    'widget.top_users.heading' => 'Najaktywniejsi użytkownicy',
];
