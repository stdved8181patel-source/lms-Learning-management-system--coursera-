<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'instructors' => User::where('role', 'instructor')->count(),
            'students' => User::where('role', 'student')->count(),
            'courses' => Course::count(),
            'enrollments' => Enrollment::count(),
            'pending_instructors' => User::where('role', 'instructor')->where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
