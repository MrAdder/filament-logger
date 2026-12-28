<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Ayarlar',
    'nav.log.label' => 'Aktivite Günlüğü',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Dışa Aktarma Şablonları',
    'resource.label.export_preset' => 'Dışa aktarma şablonu',
    'resource.label.export_presets' => 'Dışa aktarma şablonları',
    'resource.label.log' => 'Aktivite Günlüğü',
    'resource.label.logs' => 'Aktivite Günlükleri',
    'resource.label.user' => 'Kullanıcı',
    'resource.label.subject' => 'Nesne',
    'resource.label.subject_type' => 'Nesne Tipi',
    'resource.label.description' => 'Açıklama',
    'resource.label.type' => 'Tip',
    'resource.label.event' => 'Olay',
    'resource.label.logged_at' => 'Kayıt Zamanı',
    'resource.label.search' => 'Ara',
    'resource.placeholder.search' => 'Açıklama, nesne, kullanıcı veya etiketlerde ara',
    'resource.label.properties' => 'Değerler',
    'resource.label.old' => 'Eski',
    'resource.label.new' => 'Yeni',
    'resource.label.old_value' => 'Eski Değerler',
    'resource.label.new_value' => 'Yeni Değerler',
    'resource.label.properties_hint' => 'Anahtar veya değer olabilir',
    'resource.label.old_attributes' => 'Eski Nitelik veya Değer: ',
    'resource.label.new_attributes' => 'Yeni Nitelik veya Değer: ',
    'resource.label.changes' => 'Değişiklikler',
    'resource.label.risk' => 'Risk',
    'resource.label.date_preset' => 'Hazır tarih aralığı',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Önce ve sonra aynı değer: :count',
    'diff.omitted' => 'Gösterilmeyen alanlar: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Yüksek',
    'risk.medium' => 'Orta',
    'risk.low' => 'Düşük',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'İnceleme Kılavuzları',
    'action.export' => 'Dışa aktar',
    'action.export_csv' => 'CSV olarak dışa aktar',
    'action.export_json' => 'JSON olarak dışa aktar',
    'action.export_csv_preset' => 'CSV olarak dışa aktar (şablon)',
    'action.export_json_preset' => 'JSON olarak dışa aktar (şablon)',
    'action.save_export_preset' => 'Dışa aktarma şablonunu kaydet',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Şablon',
    'field.key' => 'Anahtar',
    'field.label' => 'Etiket',
    'field.icon' => 'Simge',
    'field.columns' => 'Sütunlar',
    'field.created' => 'Oluşturulma',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Dışa aktarma sıraya alındı',
    'export.queued_body' => 'Dışa aktarma hazırlanıyor. Hazır olduğunda size bildirim gönderilecek.',
    'export.ready_title' => 'Aktivite dışa aktarımınız hazır',
    'export.ready_body' => ':rows satır dışa aktarıldı.',
    'export.failed_title' => 'Aktivite dışa aktarımı başarısız oldu',
    'export.failed_body' => 'Dışa aktarma oluşturulamadı. Ayrıntılar için uygulama günlüğünü kontrol edin.',
    'export.download' => 'İndir',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Aktivite Özeti',
    'widget.overview.total' => 'Toplam Aktivite',
    'widget.overview.total_description' => 'Son :days gün',
    'widget.overview.high_risk' => 'Yüksek Risk',
    'widget.overview.high_risk_description' => 'Tespit edilen yüksek riskli işlemler',
    'widget.overview.failed_logins' => 'Başarısız Girişler',
    'widget.overview.failed_logins_description' => 'Kimlik doğrulama hataları',
    'widget.overview.unique_actors' => 'Benzersiz Aktörler',
    'widget.overview.unique_actors_description' => 'Kaydedilen farklı aktör sayısı',
    'widget.trend.heading' => 'Aktivite Eğilimi',
    'widget.high_risk.heading' => 'Yüksek Riskli İşlemler',
    'widget.top_events.heading' => 'En Sık Olaylar',
    'widget.top_users.heading' => 'En Aktif Kullanıcılar',
];
