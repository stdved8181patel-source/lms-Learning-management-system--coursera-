<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Subject;
use Carbon\Carbon;

/**
 * StudentDashboardController
 * 
 * Handles the student dashboard and attendance views.
 * Students can view their profile, attendance records, 
 * and attendance statistics (subject-wise, date-wise, percentage).
 */
class StudentDashboardController extends Controller
{
    /**
     * Display the student dashboard with attendance summary.
     */
    public function index()
    {
        $user = auth()->user();
        $student = $user->student;

        if (!$student) {
            return view('student.portal-dashboard', [
                'student' => null,
                'totalClasses' => 0,
                'presentCount' => 0,
                'absentCount' => 0,
                'attendancePercentage' => 0,
                'subjectStats' => collect(),
                'recentAttendance' => collect(),
                'monthlyData' => [],
            ]);
        }

        // Overall attendance stats
        $totalClasses = Attendance::where('student_id', $student->id)->count();
        $presentCount = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $absentCount = $totalClasses - $presentCount;
        $attendancePercentage = $totalClasses > 0
            ? round(($presentCount / $totalClasses) * 100, 1)
            : 0;

        // Subject-wise attendance breakdown
        $subjectStats = Subject::withCount([
            'attendances as total_classes' => function ($q) use ($student) {
                $q->where('student_id', $student->id);
            },
            'attendances as present_count' => function ($q) use ($student) {
                $q->where('student_id', $student->id)->where('status', 'present');
            },
        ])->get()->map(function ($subject) {
            $subject->absent_count = $subject->total_classes - $subject->present_count;
            $subject->percentage = $subject->total_classes > 0
                ? round(($subject->present_count / $subject->total_classes) * 100, 1)
                : 0;
            return $subject;
        });

        // Recent attendance records
        $recentAttendance = Attendance::with('subject')
            ->where('student_id', $student->id)
            ->latest('date')
            ->take(10)
            ->get();

        // Monthly attendance data for chart
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth()->toDateString();
            $monthEnd = $month->copy()->endOfMonth()->toDateString();

            $total = Attendance::where('student_id', $student->id)
                ->whereBetween('date', [$monthStart, $monthEnd])->count();
            $present = Attendance::where('student_id', $student->id)
                ->whereBetween('date', [$monthStart, $monthEnd])
                ->where('status', 'present')->count();

            $monthlyData[] = [
                'month'      => $month->format('M Y'),
                'present'    => $present,
                'absent'     => $total - $present,
                'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
            ];
        }

        return view('student.portal-dashboard', compact(
            'student',
            'totalClasses',
            'presentCount',
            'absentCount',
            'attendancePercentage',
            'subjectStats',
            'recentAttendance',
            'monthlyData'
        ));
    }

    /**
     * Show subject-wise attendance details.
     */
    public function subjectAttendance()
    {
        $student = auth()->user()->student;

        $subjectStats = Subject::withCount([
            'attendances as total_classes' => function ($q) use ($student) {
                $q->where('student_id', $student->id);
            },
            'attendances as present_count' => function ($q) use ($student) {
                $q->where('student_id', $student->id)->where('status', 'present');
            },
        ])->get()->map(function ($subject) {
            $subject->absent_count = $subject->total_classes - $subject->present_count;
            $subject->percentage = $subject->total_classes > 0
                ? round(($subject->present_count / $subject->total_classes) * 100, 1)
                : 0;
            return $subject;
        });

        return view('student.subject-attendance', compact('student', 'subjectStats'));
    }

    /**
     * Show date-wise attendance records with optional filters.
     */
    public function dateAttendance()
    {
        $student = auth()->user()->student;

        $query = Attendance::with('subject')
            ->where('student_id', $student->id);

        // Filter by subject if provided
        if (request()->filled('subject_id')) {
            $query->where('subject_id', request()->subject_id);
        }

        // Filter by date range
        if (request()->filled('from_date')) {
            $query->where('date', '>=', request()->from_date);
        }
        if (request()->filled('to_date')) {
            $query->where('date', '<=', request()->to_date);
        }

        $attendances = $query->latest('date')->paginate(15)->withQueryString();
        $subjects = Subject::all();

        return view('student.date-attendance', compact('student', 'attendances', 'subjects'));
    }

    /**
     * Show the student's profile page.
     */
    public function profile()
    {
        $user = auth()->user();
        $student = $user->student;

        return view('student.profile', compact('user', 'student'));
    }
}
