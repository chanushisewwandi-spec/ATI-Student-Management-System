<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('teacher_id', Auth::id())->latest()->paginate(10);
        return view('teacher.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('teacher.notifications.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'message' => 'required|string',
        'recipient' => 'required|string', // සාමාන්‍යයෙන් recipient අනිවාර්ය වේ
    ]);

    $data['teacher_id'] = Auth::id();
    $data['sent_at'] = now();

    $notification = Notification::create($data);

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Notification sent successfully!',
            'notification' => $notification
        ]);
    }

    return redirect()->route('teacher.notifications.index')->with('success', 'Notification sent');
}

public function destroy(Notification $notification)
{
    if ($notification->teacher_id !== Auth::id()) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
    }

    $notification->delete();

    return response()->json([
        'success' => true,
        'message' => 'Notification deleted successfully!'
    ]);
}
}
