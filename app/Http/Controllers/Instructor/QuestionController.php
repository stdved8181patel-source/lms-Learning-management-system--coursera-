<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;

class QuestionController extends Controller
{
    public function index(Quiz $quiz)
    {
        $this->authorizeOwner($quiz);
        $questions = $quiz->questions()->with('answers')->get();
        return view('instructor.quizzes.questions.index', compact('quiz', 'questions'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $this->authorizeOwner($quiz);

        $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:multiple_choice',
            'answers' => 'required|array|min:2',
            'answers.0.answer_text' => 'required|string|max:255',
            'answers.1.answer_text' => 'required|string|max:255',
            'answers.2.answer_text' => 'nullable|string|max:255',
            'answers.3.answer_text' => 'nullable|string|max:255',
            'correct_answer' => 'required|integer|min:0',
        ]);

        $question = $quiz->questions()->create([
            'question_text' => $request->question_text,
            'type' => $request->type,
        ]);

        // Filter out empty answers and create them
        $answers = collect($request->answers)->filter(function ($answer) {
            return !empty($answer['answer_text']);
        });

        foreach ($answers as $index => $answerData) {
            $question->answers()->create([
                'answer_text' => $answerData['answer_text'],
                'is_correct' => $index == $request->correct_answer,
            ]);
        }

        return redirect()->route('instructor.quizzes.questions.index', $quiz)
            ->with('success', 'Question added successfully.');
    }

    public function destroy(Quiz $quiz, Question $question)
    {
        $this->authorizeOwner($quiz);
        $question->delete();
        return redirect()->route('instructor.quizzes.questions.index', $quiz)
            ->with('success', 'Question deleted successfully.');
    }

    protected function authorizeOwner(Quiz $quiz)
    {
        if ($quiz->course->instructor_id !== auth()->id()) {
            abort(403);
        }
    }
}
