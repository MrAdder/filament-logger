<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Налаштування',
    'nav.log.label' => 'Лог дій',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Шаблони експорту',
    'resource.label.export_preset' => 'Шаблон експорту',
    'resource.label.export_presets' => 'Шаблони експорту',
    'resource.label.log' => 'Лога дій',
    'resource.label.logs' => 'Журнал активності',
    'resource.label.user' => 'Юзер',
    'resource.label.subject' => 'Об\'єкт',
    'resource.label.subject_type' => 'Тип об\'єкта',
    'resource.label.description' => 'Опис',
    'resource.label.type' => 'Тип',
    'resource.label.event' => 'Подія',
    'resource.label.logged_at' => 'Час',
    'resource.label.search' => 'Пошук',
    'resource.placeholder.search' => 'Пошук за описом, об\'єктом, користувачем або тегами',
    'resource.label.properties' => 'Властивості',
    'resource.label.old' => 'Старе',
    'resource.label.new' => 'Нове',
    'resource.label.old_value' => 'Старе значення',
    'resource.label.new_value' => 'Нове значення',
    'resource.label.properties_hint' => 'Може бути ключем або значенням',
    'resource.label.old_attributes' => 'Старий атрибут або значення: ',
    'resource.label.new_attributes' => 'Новий атрибут або значення: ',
    'resource.label.changes' => 'Зміни',
    'resource.label.risk' => 'Ризик',
    'resource.label.date_preset' => 'Готовий період',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Однакове значення до і після: :count',
    'diff.omitted' => 'Полів не показано: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Високий',
    'risk.medium' => 'Середній',
    'risk.low' => 'Низький',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Сценарії перевірки',
    'action.export' => 'Експорт',
    'action.export_csv' => 'Експорт у CSV',
    'action.export_json' => 'Експорт у JSON',
    'action.export_csv_preset' => 'Експорт у CSV (шаблон)',
    'action.export_json_preset' => 'Експорт у JSON (шаблон)',
    'action.save_export_preset' => 'Зберегти шаблон експорту',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Шаблон',
    'field.key' => 'Ключ',
    'field.label' => 'Назва',
    'field.icon' => 'Іконка',
    'field.columns' => 'Стовпці',
    'field.created' => 'Створено',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Експорт додано до черги',
    'export.queued_body' => 'Експорт створюється. Ви отримаєте сповіщення, коли він буде готовий.',
    'export.ready_title' => 'Експорт журналу активності готовий',
    'export.ready_body' => 'Експортовано рядків: :rows.',
    'export.failed_title' => 'Не вдалося експортувати журнал активності',
    'export.failed_body' => 'Не вдалося створити експорт. Подробиці дивіться в лозі застосунку.',
    'export.download' => 'Завантажити',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Огляд активності',
    'widget.overview.total' => 'Усього дій',
    'widget.overview.total_description' => 'За останні :days дн.',
    'widget.overview.high_risk' => 'Високий ризик',
    'widget.overview.high_risk_description' => 'Виявлено дії з високим ризиком',
    'widget.overview.failed_logins' => 'Невдалі входи',
    'widget.overview.failed_logins_description' => 'Помилки автентифікації',
    'widget.overview.unique_actors' => 'Унікальні ініціатори',
    'widget.overview.unique_actors_description' => 'Кількість різних ініціаторів',
    'widget.trend.heading' => 'Динаміка активності',
    'widget.high_risk.heading' => 'Дії з високим ризиком',
    'widget.top_events.heading' => 'Найчастіші події',
    'widget.top_users.heading' => 'Найактивніші користувачі',
];
