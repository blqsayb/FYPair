<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>FYPair — Progress Summary</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10pt; color: #333; }
        h1 { font-size: 16pt; margin: 0 0 4pt; }
        .meta { color: #777; font-size: 8pt; margin-bottom: 14pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 6pt; }
        th { text-align: left; border-bottom: 1.5pt solid #333; padding: 4pt 6pt; font-size: 8pt; text-transform: uppercase; }
        td { border-bottom: 0.5pt solid #ccc; padding: 4pt 6pt; vertical-align: top; }
        .footer { margin-top: 18pt; font-size: 8pt; color: #777; }
    </style>
</head>
<body>
    <h1>FYPair — Cohort Progress Summary</h1>
    <p class="meta">
        Faculty of Computer &amp; Mathematical Sciences, UiTM Jasin ·
        Generated {{ $generatedAt->format('d M Y H:i') }} ·
        {{ $matched }} of {{ $total }} students matched
    </p>

    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Stage</th>
                <th>Supervisor</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->staff_or_student_id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->course_stage?->value }}</td>
                    <td>{{ $student->studentProject?->supervisor?->name ?? '—' }}</td>
                    <td>{{ $student->studentProject?->overall_progress ?? 0 }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="footer">FYPair · CSP600 / CSP650 · Confidential — for FYP coordination use.</p>
</body>
</html>
