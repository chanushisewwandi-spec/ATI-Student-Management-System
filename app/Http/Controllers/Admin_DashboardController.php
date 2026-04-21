<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Models\Course;

class Admin_DashboardController extends Controller
{
    public function index()
    {
        // Total users
        $totalUsers = User::count();

        //Total Courses
        $totalCourses = Course::count();

        // Teachers
        $teacherCount = User::where('role', 'teacher')->count();

        // Students
        $studentCount = User::where('role', 'student')->count();

        // User registrations (assuming recent registrations, e.g., last 30 days)
        $userRegistrations = User::where('created_at', '>=', now()->subDays(30))->count();

        // Total departments (if departments exist, otherwise set to 0 or remove)
        $totalDepartments = 0; // Placeholder, as no department model found

        // All users for the table
        $users = User::all();

        // අලුතින්ම එකතු වූ සිසුන් 5 දෙනෙකු ලබා ගැනීම
        $recentStudents = Student::with('course')->latest()->take(5)->get();

        // අලුත්ම Courses 5ක් ලබා ගැනීම
        $activeCourses = Course::where('status', 'Active')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'teacherCount', 'studentCount', 'userRegistrations', 'totalCourses', 'users', 'recentStudents', 'activeCourses'));
    }
}
