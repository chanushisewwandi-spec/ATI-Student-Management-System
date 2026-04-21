<?php

namespace App\Http\Controllers\Teacher;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Result;
use App\Models\Student;


class ResultController extends Controller
    {
    public function index(Request $request)
    {
         $teacherId = $request->user()->id;
        $results = Result::where('teacher_id',$teacherId)->with('student')->paginate(20);
        $students = Student::all();
        return view('teacher.results.index', compact('results', 'students'));
    }

    public function create(){
        $students = Student::all();
        return view('teacher.results.create', compact('students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'student_id'=>'required|exists:students,id',
        'class_name'=>'required|string',
        'subject_name'=>'required|string',
        'exam_name'=>'required|string',
        'marks'=>'required|integer|min:0|max:100'
    ]);

        $data['teacher_id'] = $request->user()->id;
        $data['grade'] = $this->calculateGrade($data['marks']);

        Result::create($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Result saved successfully!'
            ]);
        }
        return redirect()->route('teacher.results.index')->with('success','Result saved');
    }

    public function edit($id)
    {
        $result = Result::findOrFail($id);
        $students = Student::all();

        if (request()->ajax()) {
            return response()->json([
                'result' => $result,
                'students' => $students
            ]);
        }
        return view('teacher.results.edit', compact('result', 'students'));
    }

    public function update(Request $request, $id)
    {
        $result = Result::findOrFail($id);

        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_name' => 'required|string',
            'subject_name' => 'required|string',
            'exam_name' => 'required|string',
            'marks' => 'required|integer|min:0|max:100'
        ]);

        $data['grade'] = $this->calculateGrade($data['marks']);

        $result->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Result updated successfully!'
            ]);
        }
        return redirect()->route('teacher.results.index')->with('success', 'Result updated');
    }

    public function destroy(Request $request, $id)
    {
        $result = Result::findOrFail($id);
        $result->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Result deleted successfully!'
            ]);
        }
        return redirect()->route('teacher.results.index')->with('success', 'Result deleted');
    }

    protected function calculateGrade($marks)
    {
        if($marks >= 85) return 'A';
        if($marks >= 70) return 'B';
        if($marks >= 50) return 'C';
        return 'D';
    }
}
