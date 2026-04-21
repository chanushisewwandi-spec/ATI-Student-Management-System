<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
 use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin_DashboardController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\StudentContentController;
use App\Http\Controllers\Student\MarkController;

use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Teacher\SubjectController;
use App\Http\Controllers\Teacher\ModuleController;
use App\Http\Controllers\Teacher\ScheduleController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\ResultController;
use App\Http\Controllers\Teacher\AnnouncementController;
use App\Http\Controllers\Teacher\TeacherSidebarController;
use App\Http\Controllers\Teacher\AssignmentController;
use App\Http\Controllers\Teacher\NotificationController;
use App\Http\Controllers\Admin\TeacherManagementController;

// Home
Route::get('/', function () {
    return view('welcome');
});

// AUTH + VERIFIED
Route::middleware(['auth', 'verified'])->group(function () {

    // Redirect based on role after login
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        return match($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    })->name('dashboard');


    // STUDENT ROUTES
    Route::middleware(['auth', 'verified', 'student']) // Apply auth, verification, and student role middleware
    ->prefix('student') // All routes in this group will start with /student
    ->name('student.') // All route names will be prefixed with 'student.' (e.g., student.dashboard)
    ->group(function () {

        // 1. Dashboard Route
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 2. New Content Routes (for sidebar links)
        Route::get('/subjects', [StudentContentController::class, 'subjects'])->name('subjects');
        Route::get('/subjects/{subject}', [StudentContentController::class, 'subjectDetail'])->name('subjects.detail');
        Route::get('/marks', [MarkController::class, 'index'])->name('marks');
        Route::get('/marks/download-all', [MarkController::class, 'downloadAllPDF'])->name('marks.download.all');
        Route::get('/marks/download/{resultId}', [MarkController::class, 'downloadPDF'])->name('marks.download');
        Route::get('/timetable', [StudentContentController::class, 'timetable'])->name('timetable');

    });

    // PROFILE ROUTES
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ADMIN ROUTES
Route::middleware(['auth', 'verified', 'admin', 'log.access'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [Admin_DashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.delete');

        // Moved inside Admin Middleware for security
        Route::resource('students', StudentController::class);

        // Teacher Management Routes
        Route::get('/manage-teachers', [TeacherController::class, 'index'])->name('teachers.index');
            // Additional routes for CRUD
            Route::post('/manage-teachers/store', [TeacherController::class, 'store'])->name('teachers.store');
            Route::get('/manage-teachers/edit/{id}', [TeacherController::class, 'edit'])->name('teachers.edit');
            Route::put('/manage-teachers/update/{id}', [TeacherController::class, 'update'])->name('teachers.update');
            Route::delete('/manage-teachers/destroy/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
    });

// -TEACHER ROUTES //
Route::middleware(['auth', 'verified', 'teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        // Dashboard
        Route::get('dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        // Subjects CRUD
        Route::resource('subjects', SubjectController::class);
        // Modules CRUD (AJAX)
        Route::resource('modules', ModuleController::class)->only(['store', 'update', 'destroy']);
        // Schedule CRUD
        Route::resource('schedule', ScheduleController::class);
        // Attendance
        Route::get('attendance', [AttendanceController::class,'index'])->name('attendance.index');
        Route::post('attendance', [AttendanceController::class,'store'])->name('attendance.store');
        // Results CRUD
        Route::resource('results', ResultController::class);
        // Announcements CRUD
        Route::resource('announcements', AnnouncementController::class)->except(['show']);
        // Assignments & Notifications
        Route::resource('assignments', AssignmentController::class);
        Route::resource('notifications', NotificationController::class)->except(['show','edit','update']);
        // Sidebar stats (AJAX)
        Route::get('sidebar/stats', [TeacherSidebarController::class, 'stats'])->name('sidebar.stats');
});

    // Admin routes
    Route::middleware(['can:isAdmin'])->prefix('admin')->name('admin.')->group(function(){
        Route::resource('teachers', TeacherManagementController::class)->only(['index','create','store','destroy']);
    });


//COURSE ROUTES
Route::middleware(['auth'])
    ->prefix('course') // URI Prefix: /course/
    ->name('course.')  // Name Prefix: course.
    ->group(function () {

        // Dashboard Route
        Route::get('/dashboard', function () {
            return view('course.dashboard');
        })->name('dashboard');

        // Course CRUD Routes (Manual)
        Route::get('/index', [CourseController::class, 'index'])->name('index');
        Route::get('/create', [CourseController::class, 'create'])->name('create');
        Route::post('/store', [CourseController::class, 'store'])->name('store');
        Route::get('/show/{course}', [CourseController::class, 'show'])->name('show');
        Route::get('/edit/{course}', [CourseController::class, 'edit'])->name('edit');
        Route::put('/update/{course}', [CourseController::class, 'update'])->name('update');
        Route::delete('/delete/{course}', [CourseController::class, 'destroy'])->name('destroy');
        // AJAX Route for subjects
        Route::get('/{id}/subjects', [CourseController::class, 'getSubjects'])->name('subjects');
        Route::post('/{id}/add-subject', [CourseController::class, 'addSubject'])->name('addSubject');
        Route::delete('/subject/delete/{id}', [CourseController::class, 'deleteSubject'])->name('subject.destroy');
        });


require __DIR__.'/auth.php';
