<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade as Pdf;

class MarkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentId = Auth::id();

        $results = Result::where('student_id', $studentId)->latest()->get();

        $reports = $results->map(function ($result) {
            return [
                'id' => $result->id,
                'exam' => $result->exam_name,
                'date' => $result->created_at->format('Y-m-d'),
                'status' => 'Released' // You can adjust this logic
            ];
        });

        return view('student.marks.index', compact('reports'));
    }

    /**
     * Download the specified resource as a PDF.
     */
    public function downloadPDF($resultId)
    {
        $studentId = Auth::id();
        $result = Result::where('id', $resultId)->where('student_id', $studentId)->firstOrFail();

        $data = [
            'result' => $result,
            'student' => Auth::user(),
        ];

        $pdf = Pdf::loadView('student.marks.pdf', $data);
        return $pdf->download('mark-report-' . str_replace(' ', '_', $result->exam_name) . '.pdf');
    }
}
