<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Result;
use App\Models\Student;
use App\Models\Announcement;
use App\Models\Assignment;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    public function index(Request $request){
        $user = $request->user();

        //Dynamic stats
        $totalStudents = Student::whereIn('class_name',Subject::where('teacher_id',$user->id)->pluck('class_name')->unique())->count();

        // Classes today - get schedules for today
        $dayName = now()->format('l'); //Monday
        $classesToday = Schedule::where('teacher_id',$user->id)->where('day',$dayName)->count();

        // Total Assignments
        $totalAssignments = Assignment::where('teacher_id',$user->id)->count();


        // Quick lists
        $upcoming = Schedule::where('teacher_id',$user->id)->limit(5)->get();
        $recentAnnouncements = Announcement::where('teacher_id',$user->id)->latest()->limit(5)->get();


        return view('teacher.dashboard', compact('totalStudents','classesToday','totalAssignments','upcoming','recentAnnouncements'));
    }
}
