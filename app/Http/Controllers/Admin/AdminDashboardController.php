<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Attendance;
use Carbon\Carbon;

/**
 * AdminDashboardController
 * 
 * Handles the admin dashboard, showing summary stats
 * like total students, subjects, and attendance statistics.
 */
class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard with summary data.
     */
    public function index()
    {
        // Get total counts for dashboard summary cards
        $totalStudents = Student::count();
        $totalSubjects = Subject::count();
        $totalAttendance = Attendance::count();

        // Calculate overall attendance percentage
        $presentCount = Attendance::where('status', 'present')->count();
        $attendancePercentage = $totalAttendance > 0
            ? round(($presentCount / $totalAttendance) * 100, 1)
            : 0;

        // Get today's attendance stats
        $todayDate = Carbon::today()->toDateString();
        $todayTotal = Attendance::where('date', $todayDate)->count();
        $todayPresent = Attendance::where('date', $todayDate)->where('status', 'present')->count();
        $todayAbsent = Attendance::where('date', $todayDate)->where('status', 'absent')->count();

        // Recent attendance records (last 10)
        $recentAttendance = Attendance::with(['student.user', 'subject'])
            ->latest('date')
            ->take(10)
            ->get();

        // Monthly attendance data for chart (last 6 months)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth()->toDateString();
            $monthEnd = $month->copy()->endOfMonth()->toDateString();

            $monthTotal = Attendance::whereBetween('date', [$monthStart, $monthEnd])->count();
            $monthPresent = Attendance::whereBetween('date', [$monthStart, $monthEnd])
                ->where('status', 'present')->count();

            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'present' => $monthPresent,
                'absent' => $monthTotal - $monthPresent,
                'percentage' => $monthTotal > 0 ? round(($monthPresent / $monthTotal) * 100, 1) : 0,
            ];
        }

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalSubjects',
            'totalAttendance',
            'attendancePercentage',
            'todayTotal',
            'todayPresent',
            'todayAbsent',
            'recentAttendance',
            'monthlyData'
        ));
    }
}
