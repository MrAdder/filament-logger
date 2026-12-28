<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Configurações',
    'nav.log.label' => 'Registro de atividade',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Predefinições de exportação',
    'resource.label.export_preset' => 'Predefinição de exportação',
    'resource.label.export_presets' => 'Predefinições de exportação',
    'resource.label.log' => 'Registro de atividade',
    'resource.label.logs' => 'Registros de atividade',
    'resource.label.user' => 'Usuário',
    'resource.label.subject' => 'Assunto',
    'resource.label.subject_type' => 'Tipo de assunto',
    'resource.label.description' => 'Descrição',
    'resource.label.type' => 'Tipo',
    'resource.label.event' => 'Evento',
    'resource.label.logged_at' => 'Registrado em',
    'resource.label.search' => 'Buscar',
    'resource.placeholder.search' => 'Buscar por descrição, assunto, usuário ou tags',
    'resource.label.properties' => 'Propriedades',
    'resource.label.old' => 'Antigo',
    'resource.label.new' => 'Novo',
    'resource.label.old_value' => 'Valor antigo',
    'resource.label.new_value' => 'Novo valor',
    'resource.label.properties_hint' => 'Pode ser uma chave ou valor',
    'resource.label.old_attributes' => 'Atributo ou Valor Antigo: ',
    'resource.label.new_attributes' => 'Atributo ou Valor Novo: ',
    'resource.label.changes' => 'Alterações',
    'resource.label.risk' => 'Risco',
    'resource.label.date_preset' => 'Período predefinido',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Mesmo valor antes e depois: :count',
    'diff.omitted' => 'Campos não exibidos: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Alto',
    'risk.medium' => 'Médio',
    'risk.low' => 'Baixo',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Guias de revisão',
    'action.export' => 'Exportar',
    'action.export_csv' => 'Exportar CSV',
    'action.export_json' => 'Exportar JSON',
    'action.export_csv_preset' => 'Exportar CSV (predefinição)',
    'action.export_json_preset' => 'Exportar JSON (predefinição)',
    'action.save_export_preset' => 'Salvar predefinição de exportação',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Predefinição',
    'field.key' => 'Chave',
    'field.label' => 'Rótulo',
    'field.icon' => 'Ícone',
    'field.columns' => 'Colunas',
    'field.created' => 'Criado em',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Exportação na fila',
    'export.queued_body' => 'Sua exportação está sendo gerada. Você será notificado quando estiver pronta.',
    'export.ready_title' => 'Sua exportação de atividades está pronta',
    'export.ready_body' => 'Linhas exportadas: :rows.',
    'export.failed_title' => 'Falha na exportação de atividades',
    'export.failed_body' => 'Não foi possível gerar a exportação. Verifique o log da aplicação para mais detalhes.',
    'export.download' => 'Baixar',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Visão geral das atividades',
    'widget.overview.total' => 'Total de atividades',
    'widget.overview.total_description' => 'Últimos :days dias',
    'widget.overview.high_risk' => 'Alto risco',
    'widget.overview.high_risk_description' => 'Ações de alto risco detectadas',
    'widget.overview.failed_logins' => 'Logins com falha',
    'widget.overview.failed_logins_description' => 'Falhas de autenticação',
    'widget.overview.unique_actors' => 'Autores únicos',
    'widget.overview.unique_actors_description' => 'Número de autores distintos registrados',
    'widget.trend.heading' => 'Tendência de atividades',
    'widget.high_risk.heading' => 'Ações de alto risco',
    'widget.top_events.heading' => 'Eventos mais frequentes',
    'widget.top_users.heading' => 'Usuários mais ativos',
];
