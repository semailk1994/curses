<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CodingExercise;
use App\Models\ExerciseSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExerciseController extends Controller
{
    public function show(int $id): JsonResponse
    {
        $exercise = CodingExercise::with('lesson')->findOrFail($id);
        $userSubmission = ExerciseSubmission::where('user_id', Auth::id())
            ->where('exercise_id', $id)
            ->latest()
            ->first();

        return response()->json([
            'exercise' => $exercise,
            'last_submission' => $userSubmission,
        ]);
    }

    public function submit(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $exercise = CodingExercise::findOrFail($id);

        $submission = ExerciseSubmission::create([
            'user_id' => Auth::id(),
            'exercise_id' => $exercise->id,
            'code' => $request->code,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        // Basic validation - compare with solution or run tests
        $passed = $this->evaluateExercise($exercise, $request->code);

        $submission->update([
            'status' => $passed ? 'passed' : 'failed',
            'score' => $passed ? 100 : 0,
            'test_results' => ['passed' => $passed],
        ]);

        return response()->json([
            'submission' => $submission->fresh(),
            'passed' => $passed,
        ]);
    }

    public function solution(int $id): JsonResponse
    {
        $exercise = CodingExercise::findOrFail($id);

        return response()->json([
            'solution_code' => $exercise->solution_code,
            'language' => $exercise->language,
            'explanation' => 'This is the reference solution for this exercise.',
        ]);
    }

    private function evaluateExercise(CodingExercise $exercise, string $code): bool
    {
        // Mock evaluation - real implementation would run tests
        // For now, just check if code is not empty and has some structure
        if (empty(trim($code))) return false;

        // If there's test cases defined, run basic checks
        if ($exercise->test_cases) {
            // Basic evaluation logic would go here
            return true; // Placeholder
        }

        return true;
    }
}
