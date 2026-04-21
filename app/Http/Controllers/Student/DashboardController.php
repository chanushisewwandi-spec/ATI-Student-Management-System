<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Result;
use App\Models\Attendance;
use App\Models\Announcement;
use App\Models\Schedule;

class DashboardController extends Controller
{
    // Helper method to get student
    private function getStudent()
    {
        return Student::where('email', Auth::user()->email)->first();
    }

    public function index()
    {
        $student = $this->getStudent();

        // Fallback if student profile doesn't exist
        if (!$student) {
            return view('student.dashboard', [
                'student' => (object) ['name' => $user->name, 'email' => $user->email, 'class_name' => null],
                'recent_marks' => collect(),
                'attendancePercentage' => 0,
                'schedule' => collect(),
                'recent_announcements' => collect(),
                'enrolledSubjectsCount' => 0,
                'announcementsCount' => 0
            ]);
        }

        // 1. Recent Academic Performance (පසුගිය ලකුණු 6ක්)
        $recent_marks = Result::where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // 2. Attendance Percentage
        // Using standard eloquent count
        $totalAttendances = Attendance::where('student_id', $student->id)->count();
        $presentCount = Attendance::where('student_id', $student->id)->where('status', 'present')->count();

        $attendancePercentage = $totalAttendances > 0
            ? round(($presentCount / $totalAttendances) * 100, 2)
            : 0;

        // 3. Class Schedule
        $schedule = Schedule::where('class_name', $student->class_name)
            ->orderBy('day')
            ->get();

        // Announcement Query Base
        $announcementQuery = Announcement::whereIn('recipient', ['all', $student->class_name]);

        // 4. Counts & Recent Announcements
        $announcementsCount = $announcementQuery->count();
        $recent_announcements = $announcementQuery->orderBy('created_at', 'desc')->take(6)->get();

        // 6. Enrolled Subjects Count
        $enrolledSubjectsCount = Subject::where('course_id', $student->course_id)
            ->where('class_name', $student->class_name)
            ->count();

        return view('student.dashboard', compact(
            'student',
            'recent_marks',
            'attendancePercentage',
            'schedule',
            'recent_announcements',
            'enrolledSubjectsCount',
            'announcementsCount'
        ));
    }
}
