<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index(){
        $teacherId = Auth::id();
        $schedules = Schedule::where('teacher_id', $teacherId)->get();
        $subjects = Subject::where('course_id', $schedules->first()->course_id ?? null)->with('course')->get();

        return view('teacher.schedules.index', compact('schedules', 'subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'time_slot' => 'required',
            'subject_name' => 'required|string|max:255',
            'class_name' => 'required|string|max:255',
            'course_id' => 'nullable|string|max:255',
        ]);

        $validated['teacher_id'] = Auth::id();
        Schedule::create($validated);

        return response()->json(['success' => true, 'message' => 'Schedule added successfully.']);
    }

    public function update(Request $request, Schedule $schedule)
    {
        if ($schedule->teacher_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'time_slot' => 'required',
            'subject_name' => 'required|string|max:255',
            'class_name' => 'required|string|max:255',
            'course_id' => 'nullable|string|max:255',
        ]);
        $schedule->update($validated);
        return response()->json(['success' => true, 'message' => 'Schedule updated successfully.']);
    }

    public function show(Schedule $schedule)
    {
        if ($schedule->teacher_id !== Auth::id()) abort(403);
        return view('teacher.schedules.show', compact('schedule'));
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->teacher_id !== Auth::id()) abort(403);
        $schedule->delete();
        return response()->json(['success' => true, 'message' => 'Schedule deleted successfully.']);
    }
}
