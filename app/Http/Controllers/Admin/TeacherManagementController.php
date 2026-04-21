<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeacherManagementController extends Controller
{
    public function index()
    {
        $teachers = User::where('role','teacher')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create(){
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'name'=>'required|string|max:255',
        'email'=>'required|email|unique:users,email',
        'password'=>'required|min:6'
        ]);

        $user = User::create([
        'name'=>$data['name'],
        'email'=>$data['email'],
        'password'=>Hash::make($data['password']),
        'role'=>'teacher'
        ]);

        return redirect()->route('admin.teachers.index')->with('success','Teacher added');
    }

    public function destroy(User $user)
    {
        if($user->role !== 'teacher') abort(403);
        $user->delete();
        return back()->with('success','Deleted');
    }
}
