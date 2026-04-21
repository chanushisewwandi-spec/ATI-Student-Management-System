@extends('layouts.student_app')

@section('title', 'Mark Reports')

@section('content')
<style>
    .text-maroon { color: #78013f !important; }
    .bg-maroon { background-color: #78013f !important; }

    /* Card Styles */
    .report-card {
        border: none;
        border-radius: 15px;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    /* Table Styles */
    .custom-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .custom-table thead th {
        background-color: transparent;
        color: #78013f;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        border: none;
        padding: 15px;
    }
    .custom-table tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border-radius: 10px;
        transition: 0.3s;
    }
    .custom-table tbody tr:hover { transform: scale(1.01); box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
    .custom-table tbody td { padding: 15px; border: none; vertical-align: middle; }
    .custom-table tbody td:first-child { border-radius: 10px 0 0 10px; }
    .custom-table tbody td:last-child { border-radius: 0 10px 10px 0; }

    /* Button Styles */
    .btn-maroon {
        background-color: #78013f;
        color: white;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 600;
        border: none;
        text-decoration: none;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
    }
    .btn-maroon:hover { background-color: #5a012f; color: white; transform: translateY(-2px); }

    .btn-download-all {
        background-color: #fff;
        color: #78013f;
        border: 2px solid #78013f;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 700;
        transition: 0.3s;
    }
    .btn-download-all:hover { background-color: #78013f; color: #fff; }

    .status-badge {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
    }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-maroon mb-1"><i class="fas fa-file-invoice me-2"></i> My Academic Reports</h2>
            <p class="text-muted small">View and download your examination result sheets.</p>
        </div>
        @if($reports->isNotEmpty())
            <a href="{{ route('student.marks.download.all') }}" class="btn btn-download-all shadow-sm">
                <i class="fas fa-file-pdf me-2"></i> Download All (PDF)
            </a>
        @endif
    </div><br>

    <div class="card report-card p-4">
        @if($reports->isNotEmpty())
            <div class="table-responsive">
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th>Exam Name</th>
                            <th>Subject</th>
                            <th class="text-center">Date Taken</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $report)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $report['exam'] }}</div>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $report['subject'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-secondary small"><i class="far fa-calendar-alt me-1"></i> {{ $report['date'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="status-badge bg-success bg-opacity-10 text-success">
                                        {{ $report['status'] }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('student.marks.download', ['resultId' => $report['id']]) }}" class="btn-maroon btn-sm shadow-sm">
                                        <i class="fas fa-cloud-download-alt me-2"></i> Download PDF
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <img src="https://illustrations.popsy.co/white/abstract-art-4.svg" style="width: 150px; opacity: 0.5;" alt="No reports">
                <p class="text-muted mt-3">No academic reports are available at this moment.</p>
            </div>
        @endif
    </div>
</div>
@endsection
