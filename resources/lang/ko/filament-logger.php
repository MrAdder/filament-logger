<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => '설정',
    'nav.log.label' => '활동 로그',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => '내보내기 프리셋',
    'resource.label.export_preset' => '내보내기 프리셋',
    'resource.label.export_presets' => '내보내기 프리셋',
    'resource.label.log' => '활동 로그',
    'resource.label.logs' => '활동 로그',
    'resource.label.user' => '사용자',
    'resource.label.subject' => '주제',
    'resource.label.subject_type' => '주제 유형',
    'resource.label.description' => '설명',
    'resource.label.type' => '유형',
    'resource.label.event' => '이벤트',
    'resource.label.logged_at' => '기록된 시간',
    'resource.label.search' => '검색',
    'resource.placeholder.search' => '설명, 주제, 사용자 또는 태그 검색',
    'resource.label.properties' => '속성',
    'resource.label.old' => '이전',
    'resource.label.new' => '새로운',
    'resource.label.old_value' => '이전 값',
    'resource.label.new_value' => '새로운 값',
    'resource.label.properties_hint' => '키 또는 값이 될 수 있습니다',
    'resource.label.old_attributes' => '이전 속성 또는 값: ',
    'resource.label.new_attributes' => '새로운 속성 또는 값: ',
    'resource.label.changes' => '변경 사항',
    'resource.label.risk' => '위험도',
    'resource.label.date_preset' => '기간 프리셋',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => '변경 전후 값이 같은 필드: :count',
    'diff.omitted' => '표시되지 않은 필드: :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => '높음',
    'risk.medium' => '보통',
    'risk.low' => '낮음',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => '플레이북',
    'action.export' => '내보내기',
    'action.export_csv' => 'CSV 내보내기',
    'action.export_json' => 'JSON 내보내기',
    'action.export_csv_preset' => 'CSV 내보내기 (프리셋)',
    'action.export_json_preset' => 'JSON 내보내기 (프리셋)',
    'action.save_export_preset' => '내보내기 프리셋 저장',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => '프리셋',
    'field.key' => '키',
    'field.label' => '라벨',
    'field.icon' => '아이콘',
    'field.columns' => '열',
    'field.created' => '생성일',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => '내보내기가 대기열에 추가됨',
    'export.queued_body' => '내보내기를 생성하고 있습니다. 준비되면 알려 드립니다.',
    'export.ready_title' => '활동 내보내기가 준비되었습니다',
    'export.ready_body' => ':rows개 행을 내보냈습니다.',
    'export.failed_title' => '활동 내보내기 실패',
    'export.failed_body' => '내보내기를 생성할 수 없습니다. 자세한 내용은 애플리케이션 로그를 확인하세요.',
    'export.download' => '다운로드',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => '활동 개요',
    'widget.overview.total' => '전체 활동',
    'widget.overview.total_description' => '최근 :days일',
    'widget.overview.high_risk' => '고위험',
    'widget.overview.high_risk_description' => '감지된 고위험 작업',
    'widget.overview.failed_logins' => '로그인 실패',
    'widget.overview.failed_logins_description' => '인증 실패',
    'widget.overview.unique_actors' => '고유 행위자',
    'widget.overview.unique_actors_description' => '기록된 서로 다른 행위자 수',
    'widget.trend.heading' => '활동 추이',
    'widget.high_risk.heading' => '고위험 작업',
    'widget.top_events.heading' => '주요 이벤트',
    'widget.top_users.heading' => '주요 사용자',
];
