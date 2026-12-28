<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Settings',
    'nav.log.label' => 'Activity Log',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Export Presets',
    'resource.label.export_preset' => 'Export preset',
    'resource.label.export_presets' => 'Export presets',
    'resource.label.log' => 'Activity log',
    'resource.label.logs' => 'Activity logs',
    'resource.label.user' => 'User',
    'resource.label.subject' => 'Subject',
    'resource.label.subject_type' => 'Subject type',
    'resource.label.description' => 'Description',
    'resource.label.type' => 'Type',
    'resource.label.event' => 'Event',
    'resource.label.logged_at' => 'Logged At',
    'resource.label.search' => 'Search',
    'resource.placeholder.search' => 'Search description, subject, user or tags',
    'resource.label.properties' => 'Properties',
    'resource.label.old' => 'Old',
    'resource.label.new' => 'New',
    'resource.label.old_value' => 'Old Value',
    'resource.label.new_value' => 'New Value',
    'resource.label.properties_hint' => 'Can be key or value',
    'resource.label.old_attributes' => 'Old Attribute or Value: ',
    'resource.label.new_attributes' => 'New Attribute or Value: ',
    'resource.label.changes' => 'Changes',
    'resource.label.risk' => 'Risk',
    'resource.label.date_preset' => 'Date preset',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Same value on both sides: :count',
    'diff.omitted' => 'Fields not shown: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'High',
    'risk.medium' => 'Medium',
    'risk.low' => 'Low',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Playbooks',
    'action.export' => 'Export',
    'action.export_csv' => 'Export CSV',
    'action.export_json' => 'Export JSON',
    'action.export_csv_preset' => 'Export CSV (preset)',
    'action.export_json_preset' => 'Export JSON (preset)',
    'action.save_export_preset' => 'Save export preset',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Preset',
    'field.key' => 'Key',
    'field.label' => 'Label',
    'field.icon' => 'Icon',
    'field.columns' => 'Columns',
    'field.created' => 'Created',

    /*
    |--------------------------------------------------------------------------
    | Activity Descriptions
    |--------------------------------------------------------------------------
    */

    'log.description' => ':model :event',
    'log.description_by' => ':description by :user',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Export queued',
    'export.queued_body' => 'Your export is being generated. You will be notified when it is ready.',
    'export.ready_title' => 'Your activity export is ready',
    'export.ready_body' => ':rows rows exported.',
    'export.failed_title' => 'Activity export failed',
    'export.failed_body' => 'The export could not be generated. Check the application log for details.',
    'export.download' => 'Download',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Activity Overview',
    'widget.overview.total' => 'Total Activity',
    'widget.overview.total_description' => 'Last :days days',
    'widget.overview.high_risk' => 'High Risk',
    'widget.overview.high_risk_description' => 'High-risk actions detected',
    'widget.overview.failed_logins' => 'Failed Logins',
    'widget.overview.failed_logins_description' => 'Authentication failures',
    'widget.overview.unique_actors' => 'Unique Actors',
    'widget.overview.unique_actors_description' => 'Distinct causers recorded',
    'widget.trend.heading' => 'Activity Trend',
    'widget.high_risk.heading' => 'High-Risk Actions',
    'widget.top_events.heading' => 'Top Events',
    'widget.top_users.heading' => 'Top Users',
];
