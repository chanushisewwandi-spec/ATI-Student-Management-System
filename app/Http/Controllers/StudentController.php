<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $course_filter = $request->get('course');

        $students = Student::with('course')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('first_name', 'LIKE', "%{$search}%")
                      ->orWhere('last_name', 'LIKE', "%{$search}%")
                      ->orWhere('student_code', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->when($course_filter, function ($query, $course_filter) {
                return $query->where('course_id', $course_filter);
            })
            ->orderBy('student_code', 'asc')
            ->paginate(10)
            ->withQueryString();

        $courses = Course::all();
        return view('admin.students.index', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'required|string|max:100',
            'email'           => 'required|email|unique:students,email',
            'contact_no'      => 'nullable|string|max:15',
            'address'         => 'required|string|max:255',
            'dob'             => 'required|date|before:today',
            'gender'          => 'required|in:Male,Female',
            'enrollment_date' => 'required|date',
            'course_id'       => 'required|exists:courses,id',
            'class_name'      => 'required|string|max:255',
        ]);

        // Auto Generate Student Code
        $lastStudent = Student::orderBy('id', 'desc')->first();
        $number = $lastStudent ? preg_replace("/[^0-9]/", "", $lastStudent->student_code) : 0;
        $studentCode = 'S' . str_pad((int)$number + 1, 4, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['student_code'] = $studentCode;

        Student::create($data);

        return redirect()->route('admin.students.index')->with('success', 'Student registered successfully!');
    }

    public function show(Student $student)
    {
        if (request()->ajax()) {
            return response()->json($student);
        }
        return abort(404);
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'required|string|max:100',
            'email'           => 'required|email|unique:students,email,' . $student->id,
            'contact_no'      => 'nullable|string|max:15',
            'address'         => 'required|string|max:255',
            'dob'             => 'required|date|before:today',
            'gender'          => 'required|in:Male,Female',
            'enrollment_date' => 'required|date',
            'course_id'       => 'required|exists:courses,id',
            'class_name'      => 'required|string|max:255',
        ]);

        $student->update($request->all());

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully!');
    }
}
