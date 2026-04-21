<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Result;
use App\Models\Announcement;
use App\Models\Attendance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Compose teacher sidebar data so the view can render counts without extra controller logic
        View::composer('teacher._sidebar', function ($view) {
            if (! Auth::check()) {
                $view->with('teacherSidebar', [
                    'subjects' => 0,
                    'schedules' => 0,
                    'results' => 0,
                    'announcements' => 0,
                    'attendance_today' => 0,
                ]);
                return;
            }

            $teacherId = Auth::id();
            $view->with('teacherSidebar', [
                'subjects' => Subject::where('teacher_id', $teacherId)->count(),
                'schedules' => Schedule::where('teacher_id', $teacherId)->count(),
                'results' => Result::where('teacher_id', $teacherId)->count(),
                'announcements' => Announcement::where('teacher_id', $teacherId)->count(),
                'attendance_today' => Attendance::where('teacher_id', $teacherId)->where('date', now()->toDateString())->count(),
            ]);
        });
    }
}
