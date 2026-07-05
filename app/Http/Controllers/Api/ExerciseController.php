<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CodingExercise;
use App\Models\ExerciseSubmission;
use App\Models\UserLesson;
use App\Services\CodeRunner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExerciseController extends Controller
{
    public function show(int $id): JsonResponse
    {
        $exercise = CodingExercise::with('lesson')->findOrFail($id);

        $data = ['exercise' => $exercise];

        if (Auth::check()) {
            $bestSubmission = ExerciseSubmission::where('user_id', Auth::id())
                ->where('exercise_id', $id)
                ->where('status', 'passed')
                ->first();

            $data['passed'] = $bestSubmission !== null;
        } else {
            $data['passed'] = false;
        }

        return response()->json($data);
    }

    public function run(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:50000',
        ]);

        $exercise = CodingExercise::findOrFail($id);
        $testCases = $exercise->test_cases ?? [];

        if (empty($testCases)) {
            return response()->json([
                'passed' => false,
                'tests' => [],
                'message' => 'No test cases defined for this exercise.',
            ]);
        }

        try {
            $runner = new CodeRunner();
            $result = $runner->run($exercise->language, $request->code, $testCases);

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'passed' => false,
                'tests' => [],
                'message' => 'Execution error: ' . $e->getMessage(),
            ], 422);
        }
    }

    public function submit(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:50000',
        ]);

        $exercise = CodingExercise::findOrFail($id);
        $testCases = $exercise->test_cases ?? [];
        $user = Auth::user();

        $submission = ExerciseSubmission::create([
            'user_id' => $user->id,
            'exercise_id' => $exercise->id,
            'code' => $request->code,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        try {
            $runner = new CodeRunner();
            $result = empty($testCases)
                ? ['passed' => !empty(trim($request->code)), 'tests' => []]
                : $runner->run($exercise->language, $request->code, $testCases);

            $submission->update([
                'status' => $result['passed'] ? 'passed' : 'failed',
                'score' => $result['passed'] ? 100 : 0,
                'test_results' => $result,
            ]);

            // If passed — check if all exercises for this lesson are done
            if ($result['passed']) {
                $this->checkLessonProgress($exercise, $user);
            }

            return response()->json([
                'submission' => $submission->fresh(),
                'passed' => $result['passed'],
                'tests' => $result['tests'] ?? [],
            ]);
        } catch (\Exception $e) {
            $submission->update([
                'status' => 'failed',
                'score' => 0,
                'test_results' => ['passed' => false, 'message' => $e->getMessage()],
            ]);

            return response()->json([
                'submission' => $submission->fresh(),
                'passed' => false,
                'tests' => [],
                'message' => 'Execution error: ' . $e->getMessage(),
            ], 422);
        }
    }

    public function solution(int $id): JsonResponse
    {
        $exercise = CodingExercise::findOrFail($id);

        return response()->json([
            'solution_code' => $exercise->solution_code,
            'language' => $exercise->language,
        ]);
    }

    public function byLesson(string $slug): JsonResponse
    {
        $exercise = CodingExercise::whereHas('lesson', fn ($q) => $q->where('slug', $slug))
            ->with('lesson')
            ->firstOrFail();

        $data = ['exercise' => $exercise];

        if (Auth::check()) {
            $bestSubmission = ExerciseSubmission::where('user_id', Auth::id())
                ->where('exercise_id', $exercise->id)
                ->where('status', 'passed')
                ->first();

            $data['passed'] = $bestSubmission !== null;
        } else {
            $data['passed'] = false;
        }

        return response()->json($data);
    }

    private function checkLessonProgress(CodingExercise $exercise, $user): void
    {
        $lesson = $exercise->lesson;
        if (!$lesson) return;

        // Count all exercises for this lesson
        $totalExercises = CodingExercise::where('lesson_id', $lesson->id)->count();
        if ($totalExercises === 0) return;

        // Count how many the user has passed
        $passedExerciseIds = ExerciseSubmission::where('user_id', $user->id)
            ->where('status', 'passed')
            ->whereIn('exercise_id', CodingExercise::where('lesson_id', $lesson->id)->pluck('id'))
            ->distinct('exercise_id')
            ->pluck('exercise_id')
            ->count();

        // If all exercises passed — mark lesson as completed
        if ($passedExerciseIds >= $totalExercises) {
            UserLesson::updateOrCreate(
                ['user_id' => $user->id, 'lesson_id' => $lesson->id],
                ['status' => 'completed', 'completed_at' => now()]
            );

            // Recalculate course progress
            $course = $lesson->course;
            $totalLessons = $course->lessons()->count();
            $completedLessons = $user->lessons()
                ->where('course_id', $course->id)
                ->wherePivot('status', 'completed')
                ->count();

            $progress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100, 2) : 0;
            $status = $progress >= 100 ? 'completed' : 'in_progress';

            $user->courses()->updateExistingPivot($course->id, [
                'progress' => $progress,
                'status' => $status,
                'completed_at' => $status === 'completed' ? now() : null,
                'last_activity_at' => now(),
            ]);
        }
    }
}
