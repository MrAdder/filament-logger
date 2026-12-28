<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Impostazioni',
    'nav.log.label' => 'Registro attività',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Preset di esportazione',
    'resource.label.export_preset' => 'Preset di esportazione',
    'resource.label.export_presets' => 'Preset di esportazione',
    'resource.label.log' => 'Log',
    'resource.label.logs' => 'Log',
    'resource.label.user' => 'Utente',
    'resource.label.subject' => 'Soggetto',
    'resource.label.subject_type' => 'Tipo di soggetto',
    'resource.label.description' => 'Descrizione',
    'resource.label.type' => 'Tipologia',
    'resource.label.event' => 'Evento',
    'resource.label.logged_at' => 'Registrato Il',
    'resource.label.search' => 'Cerca',
    'resource.placeholder.search' => 'Cerca per descrizione, soggetto, utente o tag',
    'resource.label.properties' => 'Proprietà',
    'resource.label.old' => 'Prima',
    'resource.label.new' => 'Ora',
    'resource.label.old_value' => 'Valore Precedente',
    'resource.label.new_value' => 'Nuovo Valore',
    'resource.label.properties_hint' => 'Può essere una chiave o un valore',
    'resource.label.old_attributes' => 'Attributo o valore precedente: ',
    'resource.label.new_attributes' => 'Nuovo attributo o valore: ',
    'resource.label.changes' => 'Modifiche',
    'resource.label.risk' => 'Rischio',
    'resource.label.date_preset' => 'Periodo predefinito',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Stesso valore prima e dopo: :count',
    'diff.omitted' => 'Campi non mostrati: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Alto',
    'risk.medium' => 'Medio',
    'risk.low' => 'Basso',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Guide di revisione',
    'action.export' => 'Esporta',
    'action.export_csv' => 'Esporta CSV',
    'action.export_json' => 'Esporta JSON',
    'action.export_csv_preset' => 'Esporta CSV (preset)',
    'action.export_json_preset' => 'Esporta JSON (preset)',
    'action.save_export_preset' => 'Salva preset di esportazione',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Preset',
    'field.key' => 'Chiave',
    'field.label' => 'Etichetta',
    'field.icon' => 'Icona',
    'field.columns' => 'Colonne',
    'field.created' => 'Data di creazione',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Esportazione in coda',
    'export.queued_body' => 'L\'esportazione è in corso di generazione. Riceverai una notifica quando sarà pronta.',
    'export.ready_title' => 'L\'esportazione delle attività è pronta',
    'export.ready_body' => 'Righe esportate: :rows.',
    'export.failed_title' => 'Esportazione delle attività non riuscita',
    'export.failed_body' => 'Impossibile generare l\'esportazione. Controlla il log dell\'applicazione per i dettagli.',
    'export.download' => 'Scarica',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Panoramica attività',
    'widget.overview.total' => 'Attività totali',
    'widget.overview.total_description' => 'Ultimi :days giorni',
    'widget.overview.high_risk' => 'Rischio alto',
    'widget.overview.high_risk_description' => 'Azioni ad alto rischio rilevate',
    'widget.overview.failed_logins' => 'Accessi non riusciti',
    'widget.overview.failed_logins_description' => 'Errori di autenticazione',
    'widget.overview.unique_actors' => 'Attori unici',
    'widget.overview.unique_actors_description' => 'Numero di autori distinti registrati',
    'widget.trend.heading' => 'Andamento attività',
    'widget.high_risk.heading' => 'Azioni ad alto rischio',
    'widget.top_events.heading' => 'Eventi più frequenti',
    'widget.top_users.heading' => 'Utenti più attivi',
];
