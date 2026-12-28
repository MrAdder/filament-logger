@php
    $groupedRows = collect($rows)->groupBy('group');
@endphp

@foreach ($groupedRows as $group => $rowsInGroup)
    @if ($groupedRows->count() > 1)
        <div class="fi-in-activity-diff-group">
            {{ \Illuminate\Support\Str::headline((string) $group) }}
        </div>
    @endif

    @foreach ($rowsInGroup as $row)
        <div class="fi-in-activity-diff-row">
            <div
                class="fi-in-activity-diff-cell fi-in-activity-diff-field"
                data-label="{{ __('Field') }}"
            >
                @if ($row['is_nested'] ?? false)
                    <span class="fi-in-activity-diff-path-parent">{{ \Illuminate\Support\Str::beforeLast($row['field'], '.') }}</span>
                    <span class="fi-in-activity-diff-path-leaf">{{ \Illuminate\Support\Str::afterLast($row['field'], '.') }}</span>
                @else
                    {{ $row['field'] }}
                @endif
            </div>

            @foreach (['old', 'new'] as $column)
                @php($cell = $row[$column])

                <div
                    class="fi-in-activity-diff-cell fi-in-activity-diff-{{ $column }} {{ $cell['empty'] ? 'fi-in-activity-diff-empty' : '' }}"
                    data-label="{{ __('filament-logger::filament-logger.resource.label.' . $column) }}"
                >
                    @if ($cell['expandable'])
                        <details>
                            <summary class="fi-in-activity-diff-summary">
                                <bdi>{{ $cell['summary'] }}</bdi>
                                <span class="fi-in-activity-diff-summary-meta">
                                    {{ $cell['line_count'] ?? 1 }}L · {{ $cell['char_count'] ?? 0 }}C
                                </span>
                            </summary>

                            @if (isset($cell['blocks']))
                                <div class="fi-in-activity-diff-code">
                                    @foreach ($cell['blocks'] as $block)
                                        @if ($block['folded'])
                                            <details>
                                                <summary class="fi-in-activity-diff-summary">⋯ {{ count($block['lines']) }}</summary>

                                                @include('filament-logger::infolists.activity-diff-lines', ['lines' => $block['lines']])
                                            </details>
                                        @else
                                            @include('filament-logger::infolists.activity-diff-lines', ['lines' => $block['lines']])
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <pre class="fi-in-activity-diff-code">{{ $cell['display'] }}</pre>
                            @endif
                        </details>
                    @else
                        <pre>{{ $cell['display'] }}</pre>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
@endforeach
