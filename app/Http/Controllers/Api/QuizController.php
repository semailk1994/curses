<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use App\Models\QuizQuestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function show(int $id): JsonResponse
    {
        $quiz = Quiz::with(['lesson', 'questions' => function ($q) {
            $q->select(['id', 'quiz_id', 'question', 'type', 'options', 'correct_answer', 'score', 'sort_order', 'explanation']);
        }])->findOrFail($id);

        return response()->json($quiz);
    }

    public function start(int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);
        $user = Auth::user();

        $attemptsCount = $quiz->userAttempts($user->id)->count();
        if ($attemptsCount >= $quiz->attempts_allowed) {
            return response()->json(['message' => 'No more attempts allowed.'], 403);
        }

        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'total_questions' => $quiz->questions()->count(),
        ]);

        return response()->json([
            'attempt' => $attempt->load('quiz.questions'),
            'time_limit' => $quiz->time_limit,
        ]);
    }

    public function submit(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'attempt_id' => 'required|exists:quiz_attempts,id',
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:quiz_questions,id',
            'answers.*.answer' => 'nullable',
        ]);

        $quiz = Quiz::findOrFail($id);
        $attempt = QuizAttempt::where('id', $request->attempt_id)
            ->where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->firstOrFail();

        if ($attempt->completed_at) {
            return response()->json(['message' => 'Already submitted.'], 409);
        }

        $correctAnswers = 0;
        $totalScore = 0;
        $earnedScore = 0;

        foreach ($request->answers as $answerData) {
            $question = QuizQuestion::findOrFail($answerData['question_id']);
            $isCorrect = $this->checkAnswer($question, $answerData['answer']);

            QuizAnswer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'answer' => $answerData['answer'],
                'is_correct' => $isCorrect,
            ]);

            if ($isCorrect) {
                $correctAnswers++;
                $earnedScore += $question->score;
            }
            $totalScore += $question->score;
        }

        $scorePercent = $totalScore > 0 ? round(($earnedScore / $totalScore) * 100, 2) : 0;
        $wrongAnswers = $attempt->total_questions - $correctAnswers;

        $attempt->update([
            'score' => $earnedScore,
            'correct_answers' => $correctAnswers,
            'wrong_answers' => $wrongAnswers,
            'time_spent' => $request->time_spent,
            'passed' => $scorePercent >= $quiz->passing_score,
            'completed_at' => now(),
        ]);

        return response()->json([
            'attempt' => $attempt->fresh()->load('answers'),
            'score_percent' => $scorePercent,
            'passed' => $scorePercent >= $quiz->passing_score,
        ]);
    }

    public function results(int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);
        $attempts = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->with('answers.question')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($attempts);
    }

    private function checkAnswer($question, $answer): bool
    {
        $correct = $question->correct_answer;

        switch ($question->type) {
            case 'single':
            case 'true_false':
                return $answer === $correct;
            case 'multiple':
                $answerArr = (array) $answer;
                $correctArr = (array) $correct;
                sort($answerArr);
                sort($correctArr);
                return $answerArr === $correctArr;
            default:
                return false;
        }
    }
}
