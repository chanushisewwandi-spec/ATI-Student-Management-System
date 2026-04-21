<!DOCTYPE html>
<html>
<head>
    <title>Mark Report</title>
    <style>
        body { font-family: sans-serif; }
        .report-card { border: 1px solid #ccc; padding: 20px; margin: 20px; border-radius: 5px; }
        h1, h2 { text-align: center; color: #78013f; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="report-card">
        <h1>Mark Report</h1>
        <h2>{{ $result->exam_name }}</h2>

        <p><strong>Student Name:</strong> {{ $student->name }}</p>
        <p><strong>Class:</strong> {{ $result->class_name }}</p>
        <p><strong>Date:</strong> {{ $result->created_at->format('Y-m-d') }}</p>

        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Marks</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $result->subject_name }}</td>
                    <td>{{ $result->marks }}</td>
                    <td>{{ $result->grade ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
