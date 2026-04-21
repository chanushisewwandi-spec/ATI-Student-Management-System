<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // Facade එක මෙලෙස විය යුතුය

class MarkController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return view('student.marks.index', ['reports' => collect()]);
        }

        $results = Result::where('student_id', $student->id)->orderBy('created_at', 'desc')->get();

        $reports = $results->map(function ($result) {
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

    public function downloadAllPDF()
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->firstOrFail();

        // සියලුම results ලබාගෙන විභාගය අනුව Group කිරීම
        $results = Result::where('student_id', $student->id)->get();
        $groupedResults = $results->groupBy('exam_name');

        $data = [
            'groupedResults' => $groupedResults,
            'student' => $student,
        ];

        $pdf = Pdf::loadView('student.marks.pdf_all', $data);
        return $pdf->download('all-mark-reports-' . $student->id . '.pdf');
    }
}