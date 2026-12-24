<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Instructor;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Http\Controllers\Admin\AdminDashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Student Dashboard (Default dashboard for students)
Route::get('/dashboard', [Student\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:student'])
    ->name('dashboard');

// Student Portal Routes (attendance tracker)
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [StudentDashboardController::class, 'profile'])->name('profile');
    Route::get('/subject-attendance', [StudentDashboardController::class, 'subjectAttendance'])->name('subject-attendance');
    Route::get('/date-attendance', [StudentDashboardController::class, 'dateAttendance'])->name('date-attendance');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', Admin\UserController::class);
    Route::resource('courses', Admin\CourseController::class);
    Route::resource('categories', Admin\CategoryController::class);
    Route::get('certificates', [Admin\CertificateController::class, 'index'])->name('certificates.index');
    Route::post('certificates', [Admin\CertificateController::class, 'store'])->name('certificates.store');
    Route::delete('certificates/{certificate}', [Admin\CertificateController::class, 'destroy'])->name('certificates.destroy');

    // Students (attendance tracker)
    Route::resource('students', Admin\StudentController::class);

    // Subjects
    Route::resource('subjects', Admin\SubjectController::class);

    // Attendance
    Route::get('attendance', [Admin\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/create', [Admin\AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('attendance', [Admin\AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('attendance/report', [Admin\AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('attendance/export-pdf', [Admin\AttendanceController::class, 'exportPdf'])->name('attendance.export-pdf');
    Route::get('attendance/{attendance}/edit', [Admin\AttendanceController::class, 'edit'])->name('attendance.edit');
    Route::put('attendance/{attendance}', [Admin\AttendanceController::class, 'update'])->name('attendance.update');
    Route::delete('attendance/{attendance}', [Admin\AttendanceController::class, 'destroy'])->name('attendance.destroy');

    // Admin Dashboard (attendance-based)
    Route::get('/admin-stats', [Admin\AdminDashboardController::class, 'index'])->name('admin-stats');
});

// Instructor Routes
Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [Instructor\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses', Instructor\CourseController::class);
    Route::resource('courses.sections', Instructor\SectionController::class);
    Route::resource('sections.lessons', Instructor\LessonController::class);
    Route::resource('courses.quizzes', Instructor\QuizController::class);
    Route::resource('quizzes.questions', Instructor\QuestionController::class);
});

// Student & General Auth Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Course Enrollment & Lessons
    Route::get('/courses', [Student\CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [Student\CourseController::class, 'show'])->name('courses.show');
    Route::post('/courses/{course}/enroll', [Student\EnrollmentController::class, 'store'])->name('courses.enroll');
    Route::get('/courses/{course}/payment', [Student\EnrollmentController::class, 'showPayment'])->name('courses.payment');
    Route::post('/courses/{course}/payment', [Student\EnrollmentController::class, 'processPayment'])->name('courses.payment.process');
    
    Route::get('/lessons/{lesson}', [Student\CourseController::class, 'showLesson'])->name('lessons.show');
    Route::post('/lessons/{lesson}/complete', [Student\CourseController::class, 'completeLesson'])->name('lessons.complete');

    // Quiz
    Route::get('/quizzes/{quiz}', [Student\QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/submit', [Student\QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/result/{result}', [Student\QuizController::class, 'result'])->name('quizzes.result');

    // Certificates (Students only)
    Route::get('/courses/{course}/certificate', [Student\CourseController::class, 'downloadCertificate'])
        ->middleware('role:student')
        ->name('courses.certificate');
});

require __DIR__.'/auth.php';
