<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'إعدادات',
    'nav.log.label' => 'سجل النشاطات',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'إعدادات التصدير المسبقة',
    'resource.label.export_preset' => 'إعداد تصدير مسبق',
    'resource.label.export_presets' => 'إعدادات التصدير المسبقة',
    'resource.label.log' => 'سجل النشاط',
    'resource.label.logs' => 'سجل النشاطات',
    'resource.label.user' => 'المستخدم',
    'resource.label.subject' => 'الموضوع',
    'resource.label.subject_type' => 'نوع الموضوع',
    'resource.label.description' => 'الوصف',
    'resource.label.type' => 'النوع',
    'resource.label.event' => 'الحدث',
    'resource.label.logged_at' => 'مسجل في',
    'resource.label.search' => 'بحث',
    'resource.placeholder.search' => 'ابحث في الوصف أو الموضوع أو المستخدم أو الوسوم',
    'resource.label.properties' => 'خصائص',
    'resource.label.old' => 'قديم',
    'resource.label.new' => 'جديد',
    'resource.label.old_value' => 'قيمة قديمة',
    'resource.label.new_value' => 'قيمة جديدة',
    'resource.label.properties_hint' => 'يمكن أن يكون مفتاحًا أو قيمة',
    'resource.label.old_attributes' => 'السمة أو القيمة القديمة: ',
    'resource.label.new_attributes' => 'السمة أو القيمة الجديدة: ',
    'resource.label.changes' => 'التغييرات',
    'resource.label.risk' => 'الخطورة',
    'resource.label.date_preset' => 'فترة زمنية محددة مسبقًا',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'حقول بالقيمة نفسها قبل التغيير وبعده: :count',
    'diff.omitted' => 'حقول غير معروضة: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'عالية',
    'risk.medium' => 'متوسطة',
    'risk.low' => 'منخفضة',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'أدلة المراجعة',
    'action.export' => 'تصدير',
    'action.export_csv' => 'تصدير CSV',
    'action.export_json' => 'تصدير JSON',
    'action.export_csv_preset' => 'تصدير CSV (إعداد مسبق)',
    'action.export_json_preset' => 'تصدير JSON (إعداد مسبق)',
    'action.save_export_preset' => 'حفظ إعداد التصدير',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'الإعداد المسبق',
    'field.key' => 'المفتاح',
    'field.label' => 'التسمية',
    'field.icon' => 'الأيقونة',
    'field.columns' => 'الأعمدة',
    'field.created' => 'تاريخ الإنشاء',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'تمت إضافة التصدير إلى قائمة الانتظار',
    'export.queued_body' => 'يجري إنشاء ملف التصدير. سيتم إشعارك عندما يصبح جاهزًا.',
    'export.ready_title' => 'ملف تصدير النشاطات جاهز',
    'export.ready_body' => 'عدد الصفوف المصدّرة: :rows.',
    'export.failed_title' => 'فشل تصدير النشاطات',
    'export.failed_body' => 'تعذّر إنشاء ملف التصدير. راجع سجل التطبيق لمعرفة التفاصيل.',
    'export.download' => 'تنزيل',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'نظرة عامة على النشاط',
    'widget.overview.total' => 'إجمالي النشاط',
    'widget.overview.total_description' => 'عدد الأيام الأخيرة: :days',
    'widget.overview.high_risk' => 'عالية الخطورة',
    'widget.overview.high_risk_description' => 'تم رصد إجراءات عالية الخطورة',
    'widget.overview.failed_logins' => 'عمليات دخول فاشلة',
    'widget.overview.failed_logins_description' => 'حالات فشل المصادقة',
    'widget.overview.unique_actors' => 'منفّذون مختلفون',
    'widget.overview.unique_actors_description' => 'عدد المنفّذين المختلفين المسجّلين',
    'widget.trend.heading' => 'اتجاه النشاط',
    'widget.high_risk.heading' => 'الإجراءات عالية الخطورة',
    'widget.top_events.heading' => 'أكثر الأحداث تكرارًا',
    'widget.top_users.heading' => 'أكثر المستخدمين نشاطًا',
];
