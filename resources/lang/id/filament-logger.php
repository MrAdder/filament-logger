<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Pengaturan',
    'nav.log.label' => 'Log Aktivitas',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Preset Ekspor',
    'resource.label.export_preset' => 'Preset ekspor',
    'resource.label.export_presets' => 'Preset ekspor',
    'resource.label.log' => 'Log aktivitas',
    'resource.label.logs' => 'Log aktivitas',
    'resource.label.user' => 'Pengguna',
    'resource.label.subject' => 'Subjek',
    'resource.label.subject_type' => 'Tipe Subjek',
    'resource.label.description' => 'Deskripsi',
    'resource.label.type' => 'Jenis',
    'resource.label.event' => 'Kegiatan',
    'resource.label.logged_at' => 'Tercatat pada',
    'resource.label.search' => 'Cari',
    'resource.placeholder.search' => 'Cari deskripsi, subjek, pengguna, atau tag',
    'resource.label.properties' => 'Properti',
    'resource.label.old' => 'Lama',
    'resource.label.new' => 'Baru',
    'resource.label.old_value' => 'Nilai Lama',
    'resource.label.new_value' => 'Nilai Baru',
    'resource.label.properties_hint' => 'Bisa berupa kunci atau nilai',
    'resource.label.old_attributes' => 'Atribut atau Nilai Lama: ',
    'resource.label.new_attributes' => 'Atribut atau Nilai Baru: ',
    'resource.label.changes' => 'Perubahan',
    'resource.label.risk' => 'Risiko',
    'resource.label.date_preset' => 'Preset tanggal',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Nilai sama sebelum dan sesudah: :count',
    'diff.omitted' => 'Kolom yang tidak ditampilkan: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Tinggi',
    'risk.medium' => 'Sedang',
    'risk.low' => 'Rendah',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Panduan Peninjauan',
    'action.export' => 'Ekspor',
    'action.export_csv' => 'Ekspor CSV',
    'action.export_json' => 'Ekspor JSON',
    'action.export_csv_preset' => 'Ekspor CSV (preset)',
    'action.export_json_preset' => 'Ekspor JSON (preset)',
    'action.save_export_preset' => 'Simpan preset ekspor',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Preset',
    'field.key' => 'Kunci',
    'field.label' => 'Label',
    'field.icon' => 'Ikon',
    'field.columns' => 'Kolom',
    'field.created' => 'Dibuat',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Ekspor masuk antrean',
    'export.queued_body' => 'Ekspor Anda sedang dibuat. Anda akan diberi tahu saat sudah siap.',
    'export.ready_title' => 'Ekspor aktivitas Anda sudah siap',
    'export.ready_body' => ':rows baris diekspor.',
    'export.failed_title' => 'Ekspor aktivitas gagal',
    'export.failed_body' => 'Ekspor tidak dapat dibuat. Periksa log aplikasi untuk detailnya.',
    'export.download' => 'Unduh',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Ringkasan Aktivitas',
    'widget.overview.total' => 'Total Aktivitas',
    'widget.overview.total_description' => ':days hari terakhir',
    'widget.overview.high_risk' => 'Risiko Tinggi',
    'widget.overview.high_risk_description' => 'Tindakan berisiko tinggi terdeteksi',
    'widget.overview.failed_logins' => 'Login Gagal',
    'widget.overview.failed_logins_description' => 'Kegagalan autentikasi',
    'widget.overview.unique_actors' => 'Pelaku Unik',
    'widget.overview.unique_actors_description' => 'Jumlah pelaku berbeda yang tercatat',
    'widget.trend.heading' => 'Tren Aktivitas',
    'widget.high_risk.heading' => 'Tindakan Berisiko Tinggi',
    'widget.top_events.heading' => 'Kegiatan Teratas',
    'widget.top_users.heading' => 'Pengguna Teratas',
];
