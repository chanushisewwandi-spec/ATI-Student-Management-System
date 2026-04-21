<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('course_code', 'LIKE', "%{$search}%");
        }

        $teachers = $query->orderBy('id', 'asc')->paginate(10);
        $courses = DB::table('courses')->select('code', 'name')->get();

        return view('admin.teacher.index', compact('teachers', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'nullable',
            'course_code' => 'required',
            'experience' => 'nullable',
        ]);

        Teacher::create($data);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher added successfully!');
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return response()->json($teacher);
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email,'.$id,
            'phone' => 'nullable',
            'course_code' => 'nullable',
            'experience' => 'nullable',
        ]);

            $teacher->update($data);
            return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully!');
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return back()->with('success', 'Teacher deleted successfully!');
    }
}
