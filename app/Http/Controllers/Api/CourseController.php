<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use App\Models\UserCourse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Course::published()->with(['category', 'instructor', 'technologies']);

        if ($request->category) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->level) {
            $query->where('level', $request->level);
        }

        if ($request->language) {
            $query->where('language', $request->language);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->technology) {
            $query->whereHas('technologies', function ($q) use ($request) {
                $q->where('slug', $request->technology);
            });
        }

        $sortField = $request->sort ?? 'created_at';
        $sortDir = $request->order ?? 'desc';
        $query->orderBy($sortField, $sortDir);

        $courses = $query->paginate($request->per_page ?? 12);

        return response()->json($courses);
    }

    public function show(string $slug): JsonResponse
    {
        $course = Course::published()
            ->with(['category', 'instructor.profile', 'technologies', 'lessons' => function ($q) {
                $q->orderBy('sort_order');
            }])
            ->where('slug', $slug)
            ->firstOrFail();

        $course->loadCount(['students']);

        // If user is authenticated and enrolled, include last_lesson info
        if (Auth::check()) {
            $user = Auth::user();
            $userCourse = $user->courses()
                ->where('course_id', $course->id)
                ->withPivot(['last_lesson_id', 'progress', 'status'])
                ->first();

            if ($userCourse) {
                $course->enrolled = true;
                $course->enrollment_status = $userCourse->pivot->status;
                $course->enrollment_progress = $userCourse->pivot->progress;
                $course->last_lesson_id = $userCourse->pivot->last_lesson_id;

                if ($userCourse->pivot->last_lesson_id) {
                    $lastLesson = Lesson::find($userCourse->pivot->last_lesson_id);
                    $course->last_lesson = $lastLesson ? [
                        'id' => $lastLesson->id,
                        'slug' => $lastLesson->slug,
                        'title' => $lastLesson->title,
                    ] : null;
                } else {
                    $course->last_lesson = null;
                }
            } else {
                $course->enrolled = false;
                $course->last_lesson = null;
            }
        }

        return response()->json($course);
    }

    public function lessons(string $slug): JsonResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        $lessons = $course->lessons()->with('resources')->get();

        if (Auth::check()) {
            $userId = Auth::id();
            $lessons->each(function ($lesson) use ($userId) {
                $progress = $lesson->users()->where('user_id', $userId)->first();
                $lesson->setRelation('user_progress', $progress);
            });
        }

        return response()->json($lessons);
    }

    public function enroll(string $slug): JsonResponse
    {
        $course = Course::published()->where('slug', $slug)->firstOrFail();
        $user = Auth::user();

        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return response()->json(['message' => 'Already enrolled.'], 409);
        }

        $user->courses()->attach($course->id, [
            'status' => 'in_progress',
            'started_at' => now(),
            'last_activity_at' => now(),
        ]);

        $course->increment('students_count');

        return response()->json(['message' => 'Successfully enrolled.'], 201);
    }

    public function progress(string $slug): JsonResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        $userCourse = Auth::user()->courses()->where('course_id', $course->id)->firstOrFail();

        return response()->json([
            'status' => $userCourse->pivot->status,
            'progress' => $userCourse->pivot->progress,
            'started_at' => $userCourse->pivot->started_at,
            'completed_at' => $userCourse->pivot->completed_at,
        ]);
    }

    public function myCourses(): JsonResponse
    {
        $courses = Auth::user()->courses()
            ->with(['category', 'instructor'])
            ->withPivot(['status', 'progress', 'rating', 'last_lesson_id'])
            ->get();

        // Eager load last lessons to avoid N+1
        $lastLessonIds = $courses->pluck('pivot.last_lesson_id')->filter()->unique()->values();
        $lastLessons = Lesson::whereIn('id', $lastLessonIds)->pluck('slug', 'id');

        // Attach last lesson slug for direct navigation
        $courses->each(function ($course) use ($lastLessons) {
            $course->last_lesson_slug = $lastLessons->get($course->pivot->last_lesson_id);
        });

        return response()->json($courses);
    }

    public function submitReview(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $course = Course::where('slug', $slug)->firstOrFail();
        $user = Auth::user();

        $userCourse = $user->courses()->where('course_id', $course->id)->firstOrFail();
        $userCourse->pivot->update([
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
        ]);

        $course->updateRating();

        return response()->json(['message' => 'Review submitted.']);
    }

    public function reviews(string $slug): JsonResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        $reviews = $course->students()
            ->wherePivotNotNull('rating')
            ->wherePivotNotNull('review')
            ->withPivot(['rating', 'review', 'updated_at'])
            ->get()
            ->map(function ($student) {
                return [
                    'user' => ['id' => $student->id, 'name' => $student->name, 'avatar' => $student->avatar],
                    'rating' => $student->pivot->rating,
                    'review' => $student->pivot->review,
                    'date' => $student->pivot->updated_at,
                ];
            });

        return response()->json($reviews);
    }

    public function categories(): JsonResponse
    {
        return response()->json(Category::where('is_active', true)->with('children')->orderBy('sort_order')->get());
    }

    public function technologies(): JsonResponse
    {
        return response()->json(Technology::orderBy('name')->get());
    }

    public function leaderboard(string $slug): JsonResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();

        $top = $course->students()
            ->orderByPivot('progress', 'desc')
            ->orderByPivot('completed_at', 'asc')
            ->limit(3)
            ->withPivot(['progress', 'status', 'completed_at'])
            ->get()
            ->map(function ($student, $index) {
                $xp = \App\Models\UserXp::where('user_id', $student->id)->first();
                return [
                    'rank' => $index + 1,
                    'user' => [
                        'id' => $student->id,
                        'name' => $student->name,
                        'avatar' => $student->avatar,
                    ],
                    'progress' => $student->pivot->progress,
                    'completed' => $student->pivot->status === 'completed',
                    'completed_at' => $student->pivot->completed_at,
                    'xp' => $xp ? $xp->total_xp : 0,
                    'level' => $xp ? $xp->level : 1,
                    'rank_icon' => $xp ? $xp->rank_icon : '🌱',
                ];
            });

        return response()->json($top);
    }
}
