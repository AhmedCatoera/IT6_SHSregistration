<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h2>Registration summary</h2>
    @if($summary)
        <p><strong>Student:</strong> {{ $summary->student_name }}</p>
        <p><strong>LRN:</strong> {{ $summary->lrn }}</p>
        <p><strong>School year:</strong> {{ $summary->sy_year_start }}–{{ $summary->sy_year_end }}</p>
        <p><strong>Grade / Track / Strand:</strong> {{ $summary->grade_level }} / {{ $summary->track }} / {{ $summary->strand }}</p>
        <p><strong>Status:</strong> {{ $summary->status }}</p>
    @endif

    <h3 style="margin-top:20px;">Documents</h3>
    <table>
        <thead><tr><th>Type</th><th>Validation</th><th>Remarks</th></tr></thead>
        <tbody>
            @foreach($documents as $d)
                <tr>
                    <td>{{ $d->document_type_name }}</td>
                    <td>{{ $d->validation_status }}</td>
                    <td>{{ $d->remarks }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
