<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Schedule;
use App\Models\Course; // අලුතින් එක් කළා
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $courseId = $request->get('course_id'); // class_name වෙනුවට course_id
        $subject_name = $request->get('subject_name');

        // 1. ගුරුවරයාට අදාළ විෂයන් සඳහා query එක සකස් කිරීම
        $subjectsQuery = Schedule::where('teacher_id', Auth::id())
            ->select('subject_name')
            ->distinct();

        // Course එකක් තෝරා ඇත්නම්, එම Course එකට අදාළ විෂයන් පමණක් පෙරීම
        if ($courseId) {
            $subjectsQuery->where('course_id', $courseId);
        }
        $teacherSubjects = $subjectsQuery->get();

        // 2. ගුරුවරයාට අදාළ පාඨමාලා (Courses) ලැයිස්තුව ලබා ගැනීම (Dropdown එක සඳහා)
        $teacherCourseIds = Schedule::where('teacher_id', Auth::id())
            ->whereNotNull('course_id')
            ->distinct()
            ->pluck('course_id');

        $courses = Course::whereIn('id', $teacherCourseIds)->orderBy('name')->get();

        $students = collect();
        $existing = [];
        $stats = ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0];

        // 3. Course ID සහ Subject එක තෝරා ඇත්නම් පමණක් සිසුන් පෙන්වීම
        if ($courseId && $subject_name) {
            $students = Student::where('course_id', $courseId)
                               ->orderBy('first_name', 'asc')
                               ->get();

            $attendanceData = Attendance::where('date', $date)
                ->where('subject_name', $subject_name)
                ->where('course_id', $courseId)
                ->where('teacher_id', Auth::id()) // අදාළ ගුරුවරයාගේ දත්ත පමණක් ලබාගැනීම තහවුරු කිරීම
                ->get();

            $existing = $attendanceData->pluck('status', 'student_id')->toArray();

            $stats = [
                'total' => $students->count(),
                'present' => $attendanceData->where('status', 'Present')->count() ?: 0,
                'absent' => $attendanceData->where('status', 'Absent')->count() ?: 0,
                'late' => $attendanceData->where('status', 'Late')->count() ?: 0,
            ];
        }

        return view('teacher.attendance.index', compact('students', 'date', 'existing', 'teacherSubjects', 'stats', 'courses', 'courseId', 'subject_name'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'course_id' => 'required',
            'subject_name' => 'required|string',
            'attendance' => 'required|array',
        ]);

        foreach ($request->attendance as $studentId => $payload) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $request->date,
                    'subject_name' => $request->subject_name,
                ],
                [

                    'teacher_id' => Auth::id(),
                    'course_id' => $request->course_id,
                    'status' => $payload['status'],
                    'class_name' => $request->class_name ?? null,
                ]
            );
        }

        return back()->with('success', 'Attendance saved successfully!');
    }
}
