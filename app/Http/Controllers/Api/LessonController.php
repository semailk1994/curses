<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\UserLesson;
use App\Services\AchievementService;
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
            $user = Auth::user();

            $progress = $lesson->users()->where('user_id', $user->id)->first();
            $lesson->setRelation('user_progress', $progress);

            // Track last viewed lesson in course
            $course = $lesson->course;
            if ($course) {
                $userCourse = $user->courses()
                    ->where('course_id', $course->id)
                    ->first();

                if ($userCourse) {
                    $userCourse->pivot->update([
                        'last_lesson_id' => $lesson->id,
                        'last_activity_at' => now(),
                    ]);
                }
            }

            // Track lesson access — increment attempts or create record
            $existing = UserLesson::where('user_id', $user->id)
                ->where('lesson_id', $lesson->id)
                ->first();

            if ($existing) {
                $existing->increment('attempts');
            } else {
                UserLesson::create([
                    'user_id' => $user->id,
                    'lesson_id' => $lesson->id,
                    'status' => 'in_progress',
                    'attempts' => 1,
                ]);
            }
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

        // Update last_lesson_id so user returns to correct position
        $user->courses()->updateExistingPivot($lesson->course_id, [
            'last_lesson_id' => $lesson->id,
            'last_activity_at' => now(),
        ]);

        return response()->json(['message' => 'Progress updated.', 'time_spent' => $userLesson->fresh()->time_spent]);
    }

    public function complete(string $slug): JsonResponse
    {
        $lesson = Lesson::where('slug', $slug)->firstOrFail();
        $user = Auth::user();

        $wasCompleted = UserLesson::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->where('status', 'completed')
            ->exists();

        $userLesson = UserLesson::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['status' => 'completed', 'completed_at' => now()]
        );

        // Update last_lesson_id so user returns to correct position
        $user->courses()->updateExistingPivot($lesson->course_id, [
            'last_lesson_id' => $lesson->id,
            'last_activity_at' => now(),
        ]);

        $course = $lesson->course;
        $totalLessons = $course->lessons()->count();
        $completedLessons = $user->lessons()
            ->where('course_id', $course->id)
            ->wherePivot('status', 'completed')
            ->count();

        $progress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100, 2) : 0;
        $status = $progress >= 100 ? 'completed' : 'in_progress';

        $user->courses()->updateExistingPivot($course->id, [
            'last_lesson_id' => $lesson->id,
            'progress' => $progress,
            'status' => $status,
            'completed_at' => $status === 'completed' ? now() : null,
            'last_activity_at' => now(),
        ]);

        $achievements = [];
        if (!$wasCompleted) {
            $service = new AchievementService();
            $service->grantFirstAchievement($user);
            $achievements = $service->onLessonCompleted($user);

            if ($status === 'completed') {
                $courseAchievements = $service->onCourseCompleted($user);
                $achievements = array_merge($achievements, $courseAchievements);
            }
        }

        $xp = \App\Models\UserXp::where('user_id', $user->id)->first();

        return response()->json([
            'message' => 'Lesson completed.',
            'course_progress' => $progress,
            'course_completed' => $status === 'completed',
            'new_achievements' => $achievements,
            'xp' => $xp ? [
                'total_xp' => $xp->total_xp,
                'level' => $xp->level,
                'title' => $xp->title,
                'rank_icon' => $xp->rank_icon,
            ] : null,
        ]);
    }
}
