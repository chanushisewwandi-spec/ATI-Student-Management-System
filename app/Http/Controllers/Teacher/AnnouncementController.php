<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Announcement;


class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $announcements = Announcement::where('teacher_id',$request->user()->id)->latest()->paginate(10);
        return view('teacher.announcements.index', compact('announcements'));
    }


    public function create(){
        return view('teacher.announcements.create');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
        'title'=>'required|string|max:255',
        'message'=>'required|string',
        'recipient'=>'nullable|string'
        ]);
        $data['teacher_id'] = $request->user()->id;
        $data['recipient'] = $data['recipient'] ?? 'All';
        Announcement::create($data);
        return redirect()->route('teacher.announcements.index')->with('success','Announcement sent');
    }

    public function edit($id)
    {
        $announcement = Announcement::where('teacher_id', auth()->id())->findOrFail($id);
        return response()->json($announcement);
    }

    public function update(Request $request, $id)
    {
        $announcement = Announcement::where('teacher_id', auth()->id())->findOrFail($id);
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'message'=>'required|string',
            'recipient'=>'nullable|string'
        ]);
        $data['recipient'] = $data['recipient'] ?? 'All';
        $announcement->update($data);
        return redirect()->route('teacher.announcements.index')->with('success','Announcement updated successfully');
    }

    public function destroy($id)
    {
        $announcement = Announcement::where('teacher_id', auth()->id())->findOrFail($id);
        $announcement->delete();
        return redirect()->route('teacher.announcements.index')->with('success','Announcement deleted successfully');
    }
}
