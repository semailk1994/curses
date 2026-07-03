<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\UserLesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        $lesson = Lesson::with(['course', 'resources', 'quiz', 'exercises'])->where('slug', $slug)->firstOrFail();

        $lesson->previous = $lesson->previousLesson();
        $lesson->next = $lesson->nextLesson();

        if (Auth::check()) {
            $progress = $lesson->users()->where('user_id', Auth::id())->first();
            $lesson->setRelation('user_progress', $progress);
        }

        return response()->json($lesson);
    }

    public function updateProgress(Request $request, string $slug): JsonResponse
    {
        $request->validate([
            'time_spent' => 'nullable|integer|min:0',
        ]);

        $lesson = Lesson::where('slug', $slug)->firstOrFail();
        $user = Auth::user();

        $userLesson = UserLesson::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['status' => 'in_progress', 'time_spent' => 0]
        );

        if ($request->time_spent) {
            $userLesson->increment('time_spent', $request->time_spent);
        }

        return response()->json(['message' => 'Progress updated.', 'time_spent' => $userLesson->fresh()->time_spent]);
    }

    public function complete(string $slug): JsonResponse
    {
        $lesson = Lesson::where('slug', $slug)->firstOrFail();
        $user = Auth::user();

        $userLesson = UserLesson::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['status' => 'completed', 'completed_at' => now()]
        );

        // Update course progress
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

        return response()->json([
            'message' => 'Lesson completed.',
            'course_progress' => $progress,
            'course_completed' => $status === 'completed',
        ]);
    }
}
