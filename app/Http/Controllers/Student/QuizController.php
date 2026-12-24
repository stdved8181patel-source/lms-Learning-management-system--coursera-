<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Quiz;
use App\Models\Enrollment;
use App\Models\StudentQuizResult;

class QuizController extends Controller
{
    public function show(Quiz $quiz)
    {
        $course = $quiz->course;

        // Check enrollment
        $isEnrolled = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->exists();

        if (!$isEnrolled) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Please enroll in this course to take the quiz.');
        }

        $quiz->load('questions.answers');

        // Check if already attempted
        $previousResult = StudentQuizResult::where('user_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->first();

        return view('quizzes.show', compact('quiz', 'course', 'previousResult'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $course = $quiz->course;

        // Check enrollment
        $isEnrolled = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->exists();

        if (!$isEnrolled) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Please enroll in this course to take the quiz.');
        }

        $quiz->load('questions.answers');

        $totalQuestions = $quiz->questions->count();
        $score = 0;
        $selectedAnswers = [];

        foreach ($quiz->questions as $question) {
            $selectedAnswerId = $request->input('question_' . $question->id);
            $selectedAnswers[$question->id] = $selectedAnswerId ? (int) $selectedAnswerId : null;

            if ($selectedAnswerId) {
                $correctAnswer = $question->answers->where('is_correct', true)->first();
                if ($correctAnswer && $correctAnswer->id == $selectedAnswerId) {
                    $score++;
                }
            }
        }

        $result = StudentQuizResult::create([
            'user_id' => auth()->id(),
            'quiz_id' => $quiz->id,
            'score' => $score,
            'total_questions' => $totalQuestions,
            'attempted_at' => now(),
        ]);

        // Store selected answers in session for result page
        session()->flash('quiz_selected_answers', $selectedAnswers);

        return redirect()->route('quizzes.result', [$quiz, $result]);
    }

    public function result(Quiz $quiz, StudentQuizResult $result)
    {
        // Only the owner can see their result
        if ($result->user_id !== auth()->id()) {
            abort(403);
        }

        $course = $quiz->course;
        $quiz->load('questions.answers');

        // Get selected answers from session, or rebuild from null (retake scenario)
        $selectedAnswers = session('quiz_selected_answers', []);

        return view('quizzes.result', compact('quiz', 'course', 'result', 'selectedAnswers'));
    }
}
