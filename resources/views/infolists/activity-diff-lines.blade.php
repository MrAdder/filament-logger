@foreach ($lines as $line)
    <pre @class(['fi-in-activity-diff-line', 'fi-in-activity-diff-line-changed' => $line['changed']])>{{ $line['text'] }}</pre>
@endforeach
