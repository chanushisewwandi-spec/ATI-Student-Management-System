<!DOCTYPE html>
<html>
<head>
    <title>All Mark Reports</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .report-card { border: 1px solid #ccc; padding: 30px; margin: 0 auto; border-radius: 5px; }
        h1 { text-align: center; color: #78013f; margin-bottom: 5px; }
        .student-info { margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        h2 { color: #78013f; border-left: 5px solid #78013f; padding-left: 10px; margin-top: 30px; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .summary-row { background-color: #f2f2f2; font-weight: bold; }
        .text-right { text-align: right; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <div class="report-card">
        <h1>Academic Performance Report</h1>

        <div class="student-info">
            <p><strong>Student Name:</strong> {{ $student->name }}</p>
            <p><strong>Student ID:</strong> {{ $student->id }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
        </div>

        @foreach($groupedResults as $examName => $results)
            <div class="exam-section">
                <h2>{{ $examName }}</h2>
                <p><strong>Exam Date:</strong> {{ $results->first()->created_at->format('Y-m-d') }}</p>

                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Marks</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = 0;
                            $subjectCount = $results->count();
                        @endphp

                        @foreach($results as $result)
                        <tr>
                            <td>{{ $result->subject_name }}</td>
                            <td>{{ $result->marks }}</td>
                            <td>{{ $result->grade ?? 'N/A' }}</td>
                        </tr>
                        @php $total += $result->marks; @endphp
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="summary-row">
                            <td class="text-right">Total Marks:</td>
                            <td colspan="2">{{ $total }}</td>
                        </tr>
                        <tr class="summary-row">
                            <td class="text-right">Average:</td>
                            <td colspan="2">
                                {{ $subjectCount > 0 ? number_format($total / $subjectCount, 2) : '0.00' }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            {{-- පිටු අතර පරතරය තැබීමට (අවසාන පිටුවට හැර) --}}
            @if(!$loop->last)
                <div class="page-break"></div>
            @endif
        @endforeach
    </div>
</body>
</html>
