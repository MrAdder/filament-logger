<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Configuración',
    'nav.log.label' => 'Bitácora de actividad',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Plantillas de exportación',
    'resource.label.export_preset' => 'Plantilla de exportación',
    'resource.label.export_presets' => 'Plantillas de exportación',
    'resource.label.log' => 'Registro de actividad',
    'resource.label.logs' => 'Registros de actividad',
    'resource.label.user' => 'Usuario',
    'resource.label.subject' => 'Asunto',
    'resource.label.subject_type' => 'Tipo de asunto',
    'resource.label.description' => 'Descripción',
    'resource.label.type' => 'Tipo',
    'resource.label.event' => 'Evento',
    'resource.label.logged_at' => 'Registrado el',
    'resource.label.search' => 'Buscar',
    'resource.placeholder.search' => 'Buscar por descripción, asunto, usuario o etiquetas',
    'resource.label.properties' => 'Propiedades',
    'resource.label.old' => 'Anterior',
    'resource.label.new' => 'Nuevo',
    'resource.label.old_value' => 'Valor anterior',
    'resource.label.new_value' => 'Valor nuevo',
    'resource.label.properties_hint' => 'Puede ser una clave o un valor',
    'resource.label.old_attributes' => 'Atributo o valor anterior: ',
    'resource.label.new_attributes' => 'Atributo o valor nuevo: ',
    'resource.label.changes' => 'Cambios',
    'resource.label.risk' => 'Riesgo',
    'resource.label.date_preset' => 'Período predefinido',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Mismo valor antes y después: :count',
    'diff.omitted' => 'Campos no mostrados: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Alto',
    'risk.medium' => 'Medio',
    'risk.low' => 'Bajo',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Guías de revisión',
    'action.export' => 'Exportar',
    'action.export_csv' => 'Exportar CSV',
    'action.export_json' => 'Exportar JSON',
    'action.export_csv_preset' => 'Exportar CSV (plantilla)',
    'action.export_json_preset' => 'Exportar JSON (plantilla)',
    'action.save_export_preset' => 'Guardar plantilla de exportación',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Plantilla',
    'field.key' => 'Clave',
    'field.label' => 'Etiqueta',
    'field.icon' => 'Icono',
    'field.columns' => 'Columnas',
    'field.created' => 'Fecha de creación',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Exportación en cola',
    'export.queued_body' => 'Se está generando la exportación. Recibirás una notificación cuando esté lista.',
    'export.ready_title' => 'Tu exportación de actividad está lista',
    'export.ready_body' => 'Filas exportadas: :rows.',
    'export.failed_title' => 'Error al exportar la actividad',
    'export.failed_body' => 'No se pudo generar la exportación. Consulta el registro de la aplicación para más detalles.',
    'export.download' => 'Descargar',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Resumen de actividad',
    'widget.overview.total' => 'Actividad total',
    'widget.overview.total_description' => 'Últimos :days días',
    'widget.overview.high_risk' => 'Riesgo alto',
    'widget.overview.high_risk_description' => 'Acciones de alto riesgo detectadas',
    'widget.overview.failed_logins' => 'Inicios de sesión fallidos',
    'widget.overview.failed_logins_description' => 'Errores de autenticación',
    'widget.overview.unique_actors' => 'Actores únicos',
    'widget.overview.unique_actors_description' => 'Número de autores distintos registrados',
    'widget.trend.heading' => 'Tendencia de actividad',
    'widget.high_risk.heading' => 'Acciones de alto riesgo',
    'widget.top_events.heading' => 'Eventos más frecuentes',
    'widget.top_users.heading' => 'Usuarios más activos',
];
