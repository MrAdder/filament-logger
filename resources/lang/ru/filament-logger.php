<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Настройки',
    'nav.log.label' => 'Лог действий',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Шаблоны экспорта',
    'resource.label.export_preset' => 'Шаблон экспорта',
    'resource.label.export_presets' => 'Шаблоны экспорта',
    'resource.label.log' => 'Лога действий',
    'resource.label.logs' => 'Журнал активности',
    'resource.label.user' => 'Юзер',
    'resource.label.subject' => 'Объект',
    'resource.label.subject_type' => 'Тип объекта',
    'resource.label.description' => 'Описание',
    'resource.label.type' => 'Тип',
    'resource.label.event' => 'Событие',
    'resource.label.logged_at' => 'Время',
    'resource.label.search' => 'Поиск',
    'resource.placeholder.search' => 'Поиск по описанию, объекту, пользователю или тегам',
    'resource.label.properties' => 'Свойства',
    'resource.label.old' => 'Старое',
    'resource.label.new' => 'Новое',
    'resource.label.old_value' => 'Старое значение',
    'resource.label.new_value' => 'Новое значение',
    'resource.label.properties_hint' => 'Может быть ключом или значением',
    'resource.label.old_attributes' => 'Старый атрибут или значение: ',
    'resource.label.new_attributes' => 'Новый атрибут или значение: ',
    'resource.label.changes' => 'Изменения',
    'resource.label.risk' => 'Риск',
    'resource.label.date_preset' => 'Готовый период',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Одинаковое значение до и после: :count',
    'diff.omitted' => 'Полей не показано: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Высокий',
    'risk.medium' => 'Средний',
    'risk.low' => 'Низкий',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Сценарии проверки',
    'action.export' => 'Экспорт',
    'action.export_csv' => 'Экспорт в CSV',
    'action.export_json' => 'Экспорт в JSON',
    'action.export_csv_preset' => 'Экспорт в CSV (шаблон)',
    'action.export_json_preset' => 'Экспорт в JSON (шаблон)',
    'action.save_export_preset' => 'Сохранить шаблон экспорта',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Шаблон',
    'field.key' => 'Ключ',
    'field.label' => 'Название',
    'field.icon' => 'Иконка',
    'field.columns' => 'Столбцы',
    'field.created' => 'Создано',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Экспорт поставлен в очередь',
    'export.queued_body' => 'Экспорт создаётся. Вы получите уведомление, когда он будет готов.',
    'export.ready_title' => 'Экспорт журнала активности готов',
    'export.ready_body' => 'Экспортировано строк: :rows.',
    'export.failed_title' => 'Не удалось экспортировать журнал активности',
    'export.failed_body' => 'Не удалось создать экспорт. Подробности смотрите в логе приложения.',
    'export.download' => 'Скачать',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Обзор активности',
    'widget.overview.total' => 'Всего действий',
    'widget.overview.total_description' => 'За последние :days дн.',
    'widget.overview.high_risk' => 'Высокий риск',
    'widget.overview.high_risk_description' => 'Обнаружены действия с высоким риском',
    'widget.overview.failed_logins' => 'Неудачные входы',
    'widget.overview.failed_logins_description' => 'Ошибки аутентификации',
    'widget.overview.unique_actors' => 'Уникальные инициаторы',
    'widget.overview.unique_actors_description' => 'Количество разных инициаторов',
    'widget.trend.heading' => 'Динамика активности',
    'widget.high_risk.heading' => 'Действия с высоким риском',
    'widget.top_events.heading' => 'Самые частые события',
    'widget.top_users.heading' => 'Самые активные пользователи',
];
