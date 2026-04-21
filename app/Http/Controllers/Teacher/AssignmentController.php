<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Assignment;
use App\Models\Subject;
use App\Models\Teacher;

class AssignmentController extends Controller
{
    public function index()
    {
        // Get the teacher record associated with the current user
        $teacher = Teacher::where('user_id', Auth::id())->first();

        // Assignments teacher_id points to users table, so use Auth::id()
        $assignments = Assignment::where('teacher_id', Auth::id())->with('subject')->latest()->paginate(10);

        // Subjects teacher_id points to teachers table, so use teacher->id
        $subjects = Subject::where('teacher_id', $teacher->id ?? 0)->get();

        return view('teacher.assignments.index', compact('assignments', 'subjects'));
    }

    public function create()
    {
        return view('teacher.assignments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_name' => 'nullable|string|max:255',
            'subject_id' => 'nullable|exists:subjects,id',
            'due_date' => 'nullable|date',
            'published' => 'sometimes|boolean',
        ]);

        $data['teacher_id'] = Auth::id();

        $assignment = Assignment::create($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Assignment created successfully!',
                'assignment' => $assignment
            ]);
        }

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment created');
    }

    public function edit(Assignment $assignment)
    {
        if ($assignment->teacher_id !== Auth::id()) abort(403);
        return view('teacher.assignments.edit', compact('assignment'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        if ($assignment->teacher_id !== Auth::id()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_name' => 'nullable|string|max:255',
            'subject_id' => 'nullable|exists:subjects,id',
            'due_date' => 'nullable|date',
            'published' => 'sometimes|boolean',
        ]);

        $assignment->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Assignment updated successfully!',
                'assignment' => $assignment
            ]);
        }

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment updated');
    }

    public function show(Assignment $assignment)
    {
        if ($assignment->teacher_id !== Auth::id()) abort(403);
        return view('teacher.assignments.show', compact('assignment'));
    }

    public function destroy(Request $request, Assignment $assignment)
    {
        if ($assignment->teacher_id !== Auth::id()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $assignment->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Assignment deleted successfully!'
            ]);
        }

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment deleted');
    }
}
