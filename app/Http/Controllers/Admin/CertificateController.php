<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function index()
    {
        // Get only STUDENT enrollments (no admin/instructor)
        $enrollments = Enrollment::with(['user', 'course.sections.lessons'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'student');
            })
            ->latest()
            ->get()
            ->map(function ($enrollment) {
                $course = $enrollment->course;
                $totalLessons = 0;
                foreach ($course->sections as $section) {
                    $totalLessons += $section->lessons->count();
                }

                $completedLessons = LessonProgress::where('user_id', $enrollment->user_id)
                    ->whereIn('lesson_id', $course->sections->flatMap->lessons->pluck('id'))
                    ->where('is_completed', true)
                    ->count();

                $enrollment->total_lessons = $totalLessons;
                $enrollment->completed_lessons = $completedLessons;
                $enrollment->is_course_completed = $totalLessons > 0 && $completedLessons >= $totalLessons;

                // Check if certificate already issued
                $enrollment->certificate = Certificate::where('user_id', $enrollment->user_id)
                    ->where('course_id', $course->id)
                    ->first();

                return $enrollment;
            });

        return view('admin.certificates.index', compact('enrollments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        // Only allow certificates for students
        $user = User::findOrFail($request->user_id);
        if ($user->role !== 'student') {
            return redirect()->back()->with('error', 'Certificates can only be issued to students.');
        }

        // Check if already issued
        $existing = Certificate::where('user_id', $request->user_id)
            ->where('course_id', $request->course_id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Certificate already issued for this student.');
        }

        Certificate::create([
            'user_id' => $request->user_id,
            'course_id' => $request->course_id,
            'certificate_code' => 'CERT-' . strtoupper(Str::random(8)),
            'issued_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Certificate issued successfully!');
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();
        return redirect()->back()->with('success', 'Certificate revoked successfully.');
    }
}
