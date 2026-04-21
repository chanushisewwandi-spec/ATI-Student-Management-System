<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Teacher\SubjectStoreRequest;
use App\Http\Requests\Teacher\SubjectUpdateRequest;

class SubjectController extends Controller
{
    /**
     * Show all subjects assigned to the teacher.
     */
    public function index()
    {
        // Login වී ඇති ගුරුවරයාට අයිති විෂයන් පමණක් ලබා ගැනීම
        $subjects = Auth::user()->subjects()
        ->withCount('students') // සිසුන් ගණන
        ->with('course', 'schedules') // course සහ schedules දත්ත
        ->latest()
        ->paginate(10);

        return view('teacher.subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new subject.
     */
    public function create()
    {
        return view('teacher.subjects.create');
    }

    /**
     * Store subject for specific teacher
     */
    public function store(SubjectStoreRequest $request)
    {
        // StoreRequest එකෙන් validation සිදු කරයි.
        $validatedData = $request->validated();

        // ගුරුවරයාගේ ID එක automatically එකතු කිරීම
        $validatedData['teacher_id'] = Auth::id();

        // දත්ත ගබඩාවේ ගබඩා කිරීම
        Subject::create($validatedData);

        return redirect()->route('teacher.subjects.index')
                         ->with('success', 'Subject has been created successfully!');
    }

    /**
     * Edit only teacher's subjects
     */
    public function edit(Subject $subject)
    {
        if ($subject->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        return view('teacher.subjects.edit', compact('subject'));
    }

    /**
     * Update an existing subject.
     */
    public function update(SubjectUpdateRequest $request, Subject $subject)
    {
        // UpdateRequest එක ඇතුලේම ගුරුවරයාට අයිති විෂයයක්දැයි පරීක්ෂා කිරීම (authorize() method එක බලන්න)

        // දත්ත යාවත්කාලීන කිරීම
        $subject->update($request->validated());

        return redirect()->route('teacher.subjects.index')
                         ->with('success', 'Subject updated successfully!');
    }

    /**
     * Delete only teacher's subjects.
     */
    public function destroy(Subject $subject)
    {
        if ($subject->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $subject->delete();

        return redirect()->route('teacher.subjects.index')
                         ->with('success', 'Subject deleted successfully!');
    }

        public function show(Subject $subject)
    {
        // Eager load the necessary relationships to prevent N+1 query issues.
        // The 'show' view requires course, schedules, and a count of students.
        $subject->loadCount('students')->load(['course', 'schedules', 'modules']);

        // Return the view and pass the loaded subject model to it.
        return view('teacher.subjects.show', compact('subject'));
    }

}
