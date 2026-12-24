<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * AttendanceController
 * 
 * Manages attendance marking, viewing, filtering, 
 * chart reports, and PDF export for the admin.
 */
class AttendanceController extends Controller
{
    /**
     * Display attendance records with filters.
     * Supports filtering by date, student, and subject.
     */
    public function index(Request $request)
    {
        $query = Attendance::with(['student.user', 'subject']);

        // Filter by date
        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        // Filter by student
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        // Filter by subject
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->latest('date')->paginate(15)->withQueryString();

        // Get all students and subjects for filter dropdowns
        $students = Student::with('user')->get();
        $subjects = Subject::all();

        return view('admin.attendance.index', compact('attendances', 'students', 'subjects'));
    }

    /**
     * Show the form for marking attendance.
     * Allows selecting date, time, subject, and marking each student.
     */
    public function create()
    {
        $students = Student::with('user')->get();
        $subjects = Subject::all();

        return view('admin.attendance.create', compact('students', 'subjects'));
    }

    /**
     * Store attendance records for multiple students.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date'       => 'required|date',
            'time'       => 'nullable',
            'subject_id' => 'required|exists:subjects,id',
            'students'   => 'required|array',
            'students.*' => 'in:present,absent',
        ]);

        $date = $request->date;
        $time = $request->time;
        $subjectId = $request->subject_id;

        // Loop through each student and create/update their attendance
        foreach ($request->students as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'date'       => $date,
                ],
                [
                    'time'   => $time,
                    'status' => $status,
                ]
            );
        }

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance marked successfully!');
    }

    /**
     * Show the form for editing a single attendance record.
     */
    public function edit(Attendance $attendance)
    {
        $students = Student::with('user')->get();
        $subjects = Subject::all();

        return view('admin.attendance.edit', compact('attendance', 'students', 'subjects'));
    }

    /**
     * Update a single attendance record.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'date'       => 'required|date',
            'time'       => 'nullable',
            'subject_id' => 'required|exists:subjects,id',
            'student_id' => 'required|exists:students,id',
            'status'     => 'required|in:present,absent',
        ]);

        $attendance->update($request->only('date', 'time', 'subject_id', 'student_id', 'status'));

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance updated successfully!');
    }

    /**
     * Delete an attendance record.
     */
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance record deleted successfully!');
    }

    /**
     * Show attendance report with charts.
     * Displays subject-wise and student-wise attendance statistics.
     */
    public function report(Request $request)
    {
        // Subject-wise attendance stats
        $subjects = Subject::withCount([
            'attendances',
            'attendances as present_count' => function ($query) {
                $query->where('status', 'present');
            },
            'attendances as absent_count' => function ($query) {
                $query->where('status', 'absent');
            },
        ])->get();

        // Student-wise attendance stats
        $students = Student::with('user')->withCount([
            'attendances',
            'attendances as present_count' => function ($query) {
                $query->where('status', 'present');
            },
            'attendances as absent_count' => function ($query) {
                $query->where('status', 'absent');
            },
        ])->get();

        // Monthly trend data for chart
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth()->toDateString();
            $monthEnd = $month->copy()->endOfMonth()->toDateString();

            $total = Attendance::whereBetween('date', [$monthStart, $monthEnd])->count();
            $present = Attendance::whereBetween('date', [$monthStart, $monthEnd])
                ->where('status', 'present')->count();

            $monthlyData[] = [
                'month'      => $month->format('M Y'),
                'present'    => $present,
                'absent'     => $total - $present,
                'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
            ];
        }

        return view('admin.attendance.report', compact('subjects', 'students', 'monthlyData'));
    }

    /**
     * Export attendance records to PDF.
     * Supports the same filters as the index view.
     */
    public function exportPdf(Request $request)
    {
        $query = Attendance::with(['student.user', 'subject']);

        // Apply filters
        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->latest('date')->get();

        // Generate PDF
        $pdf = Pdf::loadView('admin.attendance.pdf', compact('attendances'));
        
        return $pdf->download('attendance_report_' . now()->format('Y-m-d') . '.pdf');
    }
}
