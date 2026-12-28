<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'تنظیمات',
    'nav.log.label' => 'لاگ فعالیت ها',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'پیش‌تنظیم‌های خروجی',
    'resource.label.export_preset' => 'پیش‌تنظیم خروجی',
    'resource.label.export_presets' => 'پیش‌تنظیم‌های خروجی',
    'resource.label.log' => 'لاگ فعالیت',
    'resource.label.logs' => 'لاگ فعالیت ها',
    'resource.label.user' => 'کاربر',
    'resource.label.subject' => 'موضوع',
    'resource.label.subject_type' => 'نوع موضوع',
    'resource.label.description' => 'شرح',
    'resource.label.type' => 'نوع',
    'resource.label.event' => 'رویداد',
    'resource.label.logged_at' => 'لاگ شده در',
    'resource.label.search' => 'جستجو',
    'resource.placeholder.search' => 'جستجو در شرح، موضوع، کاربر یا برچسب‌ها',
    'resource.label.properties' => 'خصوصیات',
    'resource.label.old' => 'قدیمی',
    'resource.label.new' => 'جدید',
    'resource.label.old_value' => 'مقدار قدیمی',
    'resource.label.new_value' => 'مقدار جدید',
    'resource.label.properties_hint' => 'می‌تواند کلید یا مقدار باشد',
    'resource.label.old_attributes' => 'کلید یا مقدار قدیمی: ',
    'resource.label.new_attributes' => 'کلید یا مقدار جدید: ',
    'resource.label.changes' => 'تغییرات',
    'resource.label.risk' => 'ریسک',
    'resource.label.date_preset' => 'بازهٔ زمانی آماده',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'مقدار یکسان پیش و پس از تغییر: :count',
    'diff.omitted' => 'فیلدهای نمایش‌داده‌نشده: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'بالا',
    'risk.medium' => 'متوسط',
    'risk.low' => 'پایین',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'راهنماهای بررسی',
    'action.export' => 'خروجی گرفتن',
    'action.export_csv' => 'خروجی CSV',
    'action.export_json' => 'خروجی JSON',
    'action.export_csv_preset' => 'خروجی CSV (پیش‌تنظیم)',
    'action.export_json_preset' => 'خروجی JSON (پیش‌تنظیم)',
    'action.save_export_preset' => 'ذخیرهٔ پیش‌تنظیم خروجی',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'پیش‌تنظیم',
    'field.key' => 'کلید',
    'field.label' => 'برچسب',
    'field.icon' => 'آیکون',
    'field.columns' => 'ستون‌ها',
    'field.created' => 'تاریخ ایجاد',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'خروجی در صف قرار گرفت',
    'export.queued_body' => 'خروجی شما در حال آماده‌سازی است. پس از آماده شدن به شما اطلاع داده می‌شود.',
    'export.ready_title' => 'خروجی فعالیت‌های شما آماده است',
    'export.ready_body' => ':rows ردیف خروجی گرفته شد.',
    'export.failed_title' => 'خروجی گرفتن از فعالیت‌ها ناموفق بود',
    'export.failed_body' => 'ایجاد خروجی ممکن نشد. برای جزئیات، لاگ برنامه را بررسی کنید.',
    'export.download' => 'دانلود',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'نمای کلی فعالیت‌ها',
    'widget.overview.total' => 'کل فعالیت‌ها',
    'widget.overview.total_description' => ':days روز گذشته',
    'widget.overview.high_risk' => 'ریسک بالا',
    'widget.overview.high_risk_description' => 'اقدامات پرریسک شناسایی‌شده',
    'widget.overview.failed_logins' => 'ورودهای ناموفق',
    'widget.overview.failed_logins_description' => 'خطاهای احراز هویت',
    'widget.overview.unique_actors' => 'عاملان یکتا',
    'widget.overview.unique_actors_description' => 'تعداد عاملان متمایز ثبت‌شده',
    'widget.trend.heading' => 'روند فعالیت‌ها',
    'widget.high_risk.heading' => 'اقدامات پرریسک',
    'widget.top_events.heading' => 'پرتکرارترین رویدادها',
    'widget.top_users.heading' => 'فعال‌ترین کاربران',
];
