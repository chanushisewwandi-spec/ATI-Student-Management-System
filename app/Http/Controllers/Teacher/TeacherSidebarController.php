<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Result;
use App\Models\Announcement;

class TeacherSidebarController extends Controller
{
    /**
     * Return JSON stats for sidebar (counts and recent items).
     */
    public function stats(Request $request)
    {
        $teacherId = $request->user()->id;

        $subjectsCount = Subject::where('teacher_id', $teacherId)->count();
        $schedulesCount = Schedule::where('teacher_id', $teacherId)->count();
        $resultsCount = Result::where('teacher_id', $teacherId)->count();
        $announcementsCount = Announcement::where('teacher_id', $teacherId)->count();

        // For attendance, show number of classes with missing records today (simple heuristic)
        $today = now()->toDateString();
        $attendanceRecords = Attendance::where('teacher_id', $teacherId)->where('date', $today)->count();

        return response()->json([
            'subjects' => $subjectsCount,
            'schedules' => $schedulesCount,
            'results' => $resultsCount,
            'announcements' => $announcementsCount,
            'attendance_today' => $attendanceRecords,
        ]);
    }
}
