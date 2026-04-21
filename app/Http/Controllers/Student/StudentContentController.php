<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Result;
use App\Models\Schedule;

class StudentContentController extends Controller
{
    // Helper method to retrieve the current student
    private function getStudent()
    {
        return Student::where('email', Auth::user()->email)->first();
    }

    public function subjects()
    {
        $student = $this->getStudent();

        if (!$student) {
            return view('student.subjects.index', ['subjects' => collect()]);
        }

        $subjects = Subject::with('teacher')
            ->where('course_id', $student->course_id)
            ->where('class_name', $student->class_name)
            ->orderBy('name')
            ->get();

        return view('student.subjects.index', compact('subjects'));
    }

    public function subjectDetail($subject)
    {
        $student = $this->getStudent();

        if (!$student) {
            abort(404, 'Student profile not found.');
        }

        $subjectData = Subject::with('teacher')
            ->where('id', $subject)
            ->where('course_id', $student->course_id)
            ->where('class_name', $student->class_name)
            ->firstOrFail();

        $studentMarks = Result::where('student_id', $student->id)
            ->where('subject_name', $subjectData->name)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.subjects.detail', compact('subjectData', 'studentMarks', 'student'));
    }

    public function timetable()
    {
        $student = $this->getStudent();

        if (!$student) {
            return view('student.timetable.index', ['timetableData' => collect()]);
        }

        $timetableData = Schedule::where('class_name', $student->class_name)
            ->where('course_id', $student->course_id)
            ->orderBy('day')
            ->get()
            ->groupBy('day');

        return view('student.timetable.index', compact('timetableData'));
    }
}
