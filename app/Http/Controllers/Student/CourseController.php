<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Enrollment;
use App\Models\Certificate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::where('status', 'published')->with(['instructor', 'category']);
        
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $courses = $query->latest()->get();
        $categories = Category::all();
        
        return view('courses.index', compact('courses', 'categories'));
    }

    public function show(Course $course)
    {
        $course->load(['sections.lessons', 'instructor', 'category', 'quizzes' => function($q) {
            $q->withCount('questions');
        }]);
        $isEnrolled = auth()->check() && Enrollment::where('user_id', auth()->id())->where('course_id', $course->id)->exists();
        
        // Fetch related courses
        $relatedCourses = Course::where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->where('status', 'published')
            ->with(['instructor', 'category'])
            ->limit(3)
            ->get();

        // Get quiz results for enrolled user
        $quizResults = [];
        $certificate = null;
        $completedLessons = 0;
        $totalLessons = 0;

        if ($isEnrolled) {
            $quizResults = \App\Models\StudentQuizResult::where('user_id', auth()->id())
                ->whereIn('quiz_id', $course->quizzes->pluck('id'))
                ->get()
                ->keyBy('quiz_id');

            // Calculate completion
            $allLessonIds = $course->sections->flatMap->lessons->pluck('id');
            $totalLessons = $allLessonIds->count();
            $completedLessons = LessonProgress::where('user_id', auth()->id())
                ->whereIn('lesson_id', $allLessonIds)
                ->where('is_completed', true)
                ->count();

            // Check for certificate
            $certificate = Certificate::where('user_id', auth()->id())
                ->where('course_id', $course->id)
                ->first();
        }

        return view('courses.show', compact('course', 'isEnrolled', 'quizResults', 'certificate', 'completedLessons', 'totalLessons', 'relatedCourses'));
    }

    public function showLesson(Lesson $lesson)
    {
        $course = $lesson->section->course;
        
        // Check enrollment
        $isEnrolled = Enrollment::where('user_id', auth()->id())->where('course_id', $course->id)->exists();
        if (!$isEnrolled) {
            return redirect()->route('courses.show', $course)->with('error', 'Please enroll to watch lessons.');
        }

        $lesson->load('section.course.sections.lessons');
        $progress = LessonProgress::where('user_id', auth()->id())->where('lesson_id', $lesson->id)->first();

        return view('courses.lesson', compact('lesson', 'progress'));
    }

    public function completeLesson(Request $request, Lesson $lesson)
    {
        LessonProgress::updateOrCreate(
            ['user_id' => auth()->id(), 'lesson_id' => $lesson->id],
            ['is_completed' => true]
        );

        // Find next lesson
        $currentSection = $lesson->section;
        $nextLesson = $currentSection->lessons()->where('order', '>', $lesson->order)->orderBy('order')->first();

        if (!$nextLesson) {
            $nextSection = $currentSection->course->sections()->where('order', '>', $currentSection->order)->orderBy('order')->first();
            if ($nextSection) {
                $nextLesson = $nextSection->lessons()->orderBy('order')->first();
            }
        }

        if ($nextLesson) {
            return redirect()->route('lessons.show', $nextLesson)->with('success', 'Lesson completed!');
        }

        return redirect()->route('courses.show', $lesson->section->course)->with('success', 'You have completed the course!');
    }

    public function downloadCertificate(Course $course)
    {
        $certificate = Certificate::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();

        if (!$certificate) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'No certificate available for this course yet.');
        }

        $certificate->load(['user', 'course']);

        return view('certificates.show', compact('certificate'));
    }
}
