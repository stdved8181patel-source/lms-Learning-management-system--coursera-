<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $enrollments = Enrollment::with('course')->where('user_id', $user->id)->get();
        return view('student.dashboard', compact('enrollments'));
    }
}
