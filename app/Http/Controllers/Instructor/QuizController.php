<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Quiz;

class QuizController extends Controller
{
    public function index(Course $course)
    {
        $this->authorizeOwner($course);
        $quizzes = $course->quizzes()->withCount('questions')->get();
        return view('instructor.courses.quizzes.index', compact('course', 'quizzes'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeOwner($course);

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $course->quizzes()->create([
            'title' => $request->title,
        ]);

        return redirect()->route('instructor.courses.quizzes.index', $course)->with('success', 'Quiz created successfully.');
    }

    public function destroy(Course $course, Quiz $quiz)
    {
        $this->authorizeOwner($course);
        $quiz->delete();
        return redirect()->route('instructor.courses.quizzes.index', $course)->with('success', 'Quiz deleted successfully.');
    }

    protected function authorizeOwner(Course $course)
    {
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }
    }
}
