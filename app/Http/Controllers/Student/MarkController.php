<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class MarkController extends Controller
{
    /**
     * Helper to retrieve current student
     */
    private function getStudent()
    {
        return Student::where('email', Auth::user()->email)->first();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $student = $this->getStudent();
        if (!$student) {
            return view('student.marks.index', ['reports' => collect()]);
        }

        // Fetch results using the student's ID from the students table
        $results = Result::where('student_id', $student->id)->orderBy('exam_name', 'asc')->get();

        $reports = $results->map(function ($result) {
            // Use optional() or null coalescence if subject_name might be missing
            return [
                'id' => $result->id,
                'exam' => $result->exam_name,
                'subject' => $result->subject_name,
                'date' => $result->created_at->format('Y-m-d'),
                'status' => 'Released'
            ];
        });

        return view('student.marks.index', compact('reports'));
    }

    /**
     * Download the specified resource as a PDF.
     */
    public function downloadPDF($resultId)
    {
        $student = $this->getStudent();
        if (!$student) abort(404, 'Student profile not found');

        $result = Result::where('id', $resultId)->where('student_id', $student->id)->firstOrFail();

        $data = [
            'result' => $result,
            'student' => Auth::user(), // Passing user to access name in the PDF
        ];

        $pdf = Pdf::loadView('student.marks.pdf', $data);
        return $pdf->download('mark-report-' . str_replace(' ', '_', $result->exam_name) . '.pdf');
    }

    /**
     * Download all resources as a single PDF.
     */
    public function downloadAllPDF()
    {
        $student = $this->getStudent();
        if (!$student) abort(404, 'Student profile not found');

        // Fetch all results for the student
        $results = Result::where('student_id', $student->id)->latest()->get();

        // Group results by exam name to display them nicely in the PDF
        $groupedResults = $results->groupBy('exam_name');

        $data = [
            'groupedResults' => $groupedResults,
            'student' => Auth::user(),
        ];

        $pdf = Pdf::loadView('student.marks.pdf_all', $data);
        return $pdf->download('all-mark-reports-' . $student->id . '.pdf');
    }
}
