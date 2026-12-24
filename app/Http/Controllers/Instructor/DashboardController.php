<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Redirect if not approved
        if ($user->status !== 'active') {
            return view('instructor.pending');
        }

        $courseIds = Course::where('instructor_id', $user->id)->pluck('id');
        
        $stats = [
            'courses' => $courseIds->count(),
            'students' => Enrollment::whereIn('course_id', $courseIds)->count(),
            'draft_courses' => Course::where('instructor_id', $user->id)->where('status', 'draft')->count(),
        ];

        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->whereIn('course_id', $courseIds)
            ->latest()
            ->take(5)
            ->get();

        return view('instructor.dashboard', compact('stats', 'recentEnrollments'));
    }
}
