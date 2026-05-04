<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #999; padding: 4px; }
        th { background: #eee; }
        .meta { margin-bottom: 8px; font-size: 10px; color: #444; }
    </style>
</head>
<body>
    <h2>Registration report</h2>
    @if(! empty($filterLabels ?? []))
        <p class="meta"><strong>Applied filters:</strong> {{ implode(' · ', $filterLabels) }}</p>
    @else
        <p class="meta">No filters applied (all active registrations in the summary view).</p>
    @endif
    <table>
        <thead><tr>
            <th>SY</th><th>Grade</th><th>Track</th><th>Strand</th><th>Status</th><th>Total</th>
        </tr></thead>
        <tbody>
            @foreach($rows as $r)
                <tr>
                    <td>{{ $r->year_start }}–{{ $r->year_end }}</td>
                    <td>{{ $r->grade_level }}</td>
                    <td>{{ $r->track }}</td>
                    <td>{{ $r->strand }}</td>
                    <td>{{ $r->status }}</td>
                    <td>{{ $r->total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
