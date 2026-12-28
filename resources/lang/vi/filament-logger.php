<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Cài đặt',
    'nav.log.label' => 'Nhật ký hoạt động',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Mẫu xuất dữ liệu',
    'resource.label.export_preset' => 'Mẫu xuất dữ liệu',
    'resource.label.export_presets' => 'Mẫu xuất dữ liệu',
    'resource.label.log' => 'Nhật ký hoạt động',
    'resource.label.logs' => 'Nhật ký hoạt động',
    'resource.label.user' => 'Người dùng',
    'resource.label.subject' => 'Chủ đề',
    'resource.label.subject_type' => 'Loại chủ đề',
    'resource.label.description' => 'Mô tả',
    'resource.label.type' => 'Kiểu',
    'resource.label.event' => 'Sự kiện',
    'resource.label.logged_at' => 'Lúc',
    'resource.label.search' => 'Tìm kiếm',
    'resource.placeholder.search' => 'Tìm theo mô tả, chủ đề, người dùng hoặc thẻ',
    'resource.label.properties' => 'Thuộc tính',
    'resource.label.old' => 'Cũ',
    'resource.label.new' => 'Mới',
    'resource.label.old_value' => 'Giá trị cũ',
    'resource.label.new_value' => 'Giá trị mới',
    'resource.label.properties_hint' => 'Có thể là khóa hoặc giá trị',
    'resource.label.old_attributes' => 'Thuộc tính hoặc giá trị cũ: ',
    'resource.label.new_attributes' => 'Thuộc tính hoặc giá trị mới: ',
    'resource.label.changes' => 'Thay đổi',
    'resource.label.risk' => 'Rủi ro',
    'resource.label.date_preset' => 'Khoảng thời gian có sẵn',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Giá trị giống nhau trước và sau: :count',
    'diff.omitted' => 'Số trường không hiển thị: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Cao',
    'risk.medium' => 'Trung bình',
    'risk.low' => 'Thấp',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Hướng dẫn rà soát',
    'action.export' => 'Xuất',
    'action.export_csv' => 'Xuất CSV',
    'action.export_json' => 'Xuất JSON',
    'action.export_csv_preset' => 'Xuất CSV (theo mẫu)',
    'action.export_json_preset' => 'Xuất JSON (theo mẫu)',
    'action.save_export_preset' => 'Lưu mẫu xuất dữ liệu',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Mẫu',
    'field.key' => 'Khóa',
    'field.label' => 'Nhãn',
    'field.icon' => 'Biểu tượng',
    'field.columns' => 'Cột',
    'field.created' => 'Ngày tạo',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Đã đưa yêu cầu xuất vào hàng đợi',
    'export.queued_body' => 'Dữ liệu xuất của bạn đang được tạo. Bạn sẽ được thông báo khi hoàn tất.',
    'export.ready_title' => 'Dữ liệu xuất hoạt động đã sẵn sàng',
    'export.ready_body' => 'Đã xuất :rows dòng.',
    'export.failed_title' => 'Xuất dữ liệu hoạt động thất bại',
    'export.failed_body' => 'Không thể tạo dữ liệu xuất. Hãy kiểm tra nhật ký ứng dụng để biết chi tiết.',
    'export.download' => 'Tải xuống',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Tổng quan hoạt động',
    'widget.overview.total' => 'Tổng số hoạt động',
    'widget.overview.total_description' => ':days ngày qua',
    'widget.overview.high_risk' => 'Rủi ro cao',
    'widget.overview.high_risk_description' => 'Các thao tác rủi ro cao được phát hiện',
    'widget.overview.failed_logins' => 'Đăng nhập thất bại',
    'widget.overview.failed_logins_description' => 'Lỗi xác thực',
    'widget.overview.unique_actors' => 'Người thực hiện riêng biệt',
    'widget.overview.unique_actors_description' => 'Số người thực hiện khác nhau được ghi nhận',
    'widget.trend.heading' => 'Xu hướng hoạt động',
    'widget.high_risk.heading' => 'Thao tác rủi ro cao',
    'widget.top_events.heading' => 'Sự kiện phổ biến nhất',
    'widget.top_users.heading' => 'Người dùng tích cực nhất',
];
