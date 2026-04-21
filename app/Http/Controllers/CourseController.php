<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Course;
use App\Models\Teacher; // Teacher model එක import කළා
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::query()->withCount('students');

        // සෙවුම් පහසුකම (Search functionality)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('code', 'LIKE', "%{$search}%")
                  ->orWhere('id', 'LIKE', "%{$search}%");
            });
        }

        $courses = $query->orderBy('id', 'asc')->paginate(10);

        // ගුරුවරුන්ගේ ලැයිස්තුව ලබා ගැනීම (Dropdown එක සඳහා)
        $teachers = Teacher::select('id', 'name')->orderBy('name')->get();

        return view('course.index', compact('courses', 'teachers'));
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|unique:courses,name|max:150',
            'code'        => 'nullable|string|unique:courses,code|max:20',
            'description' => 'nullable|string',
            'duration'    => 'nullable|string|max:50',
            'teacher_id'  => 'nullable|exists:teachers,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Course::create($request->all());
        return redirect()->route('course.index')->with('success', 'Course created successfully!');
    }

    public function edit($id)
    {
        $course = Course::where('id', $id)->firstOrFail();
        if (request()->ajax()) {
            return response()->json($course);
        }
        return view('course.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::where('id', $id)->firstOrFail();
        $validator = Validator::make($request->all(), [
            'name'   => 'required|string|unique:courses,name,'.$course->id.'|max:150',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $course->update($request->all());
        return redirect()->route('course.index')->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        if ($course->students()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete course. It has enrolled students.');
        }
        $course->delete();
        return redirect()->route('course.index')->with('success', 'Course deleted successfully!');
    }

    // --- නව පහසුකම: AJAX හරහා විෂයන් ලබා ගැනීම ---
    public function getSubjects($id)
    {
        // මෙහිදී with('teacher') එකතු කළා ලිස්ට් එකේ නම පෙන්වීමට
        $subjects = Subject::where('course_id', $id)->with('teacher')->get();

        if ($subjects->isEmpty()) {
            return response()->json([]);
        }

        return response()->json($subjects);
    }

    public function addSubject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|max:150',
            'class_name' => 'required|in:Full Time,Part Time',
            'teacher_id' => 'nullable|exists:teachers,id', // පවතින ගුරුවරයෙක් දැයි පරීක්ෂා කිරීම
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        try {
            Subject::create([
                'course_id'  => $id,
                'name'       => $request->name,
                'class_name' => $request->class_name,
                'teacher_id' => $request->teacher_id,
            ]);

            return response()->json(['success' => true, 'message' => 'Subject added successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Database Error: ' . $e->getMessage()], 500);
        }
    }

    public function deleteSubject($id)
    {
        $subject = Subject::find($id);
        if ($subject) {
            $subject->delete();
            return response()->json(['success' => true, 'message' => 'Subject deleted!']);
        }
        return response()->json(['success' => false, 'message' => 'Subject not found!'], 404);
    }
}
