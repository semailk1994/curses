<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Course;
use App\Models\CodingExercise;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ─── Dashboard Stats ───
    public function stats(): JsonResponse
    {
        $usersCount = User::count();
        $coursesCount = Course::count();
        $activeSubscriptions = Subscription::where('status', 'active')->count();
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        $usersByMonth = User::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $revenueByMonth = Payment::where('status', 'completed')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'users_count' => $usersCount,
            'courses_count' => $coursesCount,
            'active_subscriptions' => $activeSubscriptions,
            'total_revenue' => $totalRevenue,
            'users_by_month' => $usersByMonth,
            'revenue_by_month' => $revenueByMonth,
            'recent_users' => User::latest()->take(5)->get(['id', 'name', 'email', 'created_at']),
            'recent_payments' => Payment::with('user:id,name')->latest()->take(5)->get(),
        ]);
    }

    // ─── Users Management ───
    public function users(Request $request): JsonResponse
    {
        $query = User::query();
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }
        if ($request->role) $query->where('role', $request->role);
        if ($request->status) $query->where('status', $request->status);

        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        return response()->json($users);
    }

    public function userShow(int $id): JsonResponse
    {
        return response()->json(User::with(['profile', 'subscriptions.plan', 'courses.category'])->findOrFail($id));
    }

    public function userUpdate(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'role' => 'sometimes|string|in:admin,instructor,student',
            'status' => 'sometimes|string|in:active,inactive,banned',
        ]);
        $user->update($validated);
        return response()->json($user);
    }

    public function banUser(int $id): JsonResponse
    {
        User::findOrFail($id)->update(['status' => 'banned']);
        return response()->json(['message' => 'User banned.']);
    }

    public function unbanUser(int $id): JsonResponse
    {
        User::findOrFail($id)->update(['status' => 'active']);
        return response()->json(['message' => 'User unbanned.']);
    }

    // ─── Image Upload ───
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'folder' => 'sometimes|string|in:courses,lessons,blog,avatars,general',
        ]);

        $folder = $request->input('folder', 'general');
        $path = $request->file('image')->store("uploads/{$folder}", 'public');

        return response()->json([
            'url' => Storage::disk('public')->url($path),
            'path' => $path,
        ]);
    }

    public function deleteImage(Request $request): JsonResponse
    {
        $request->validate(['path' => 'required|string']);

        // Security: prevent path traversal
        $path = $request->path;
        if (!str_starts_with($path, 'uploads/')) {
            return response()->json(['message' => 'Invalid path.'], 400);
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        return response()->json(['message' => 'Image deleted.']);
    }

    // ─── Categories & Technologies for forms ───
    public function formData(): JsonResponse
    {
        return response()->json([
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'slug', 'icon', 'color']),
            'technologies' => Technology::orderBy('name')->get(['id', 'name', 'slug', 'icon', 'color']),
            'instructors' => User::whereIn('role', ['admin', 'instructor'])->get(['id', 'name', 'email']),
        ]);
    }

    // ─── Course Detail with relationships ───
    public function courseShow(int $id): JsonResponse
    {
        $course = Course::with([
            'category',
            'technologies',
            'instructor:id,name,email',
            'lessons' => function ($q) {
                $q->orderBy('sort_order');
            },
            'lessons.quiz' => function ($q) {
                $q->with(['questions' => fn ($qq) => $qq->orderBy('sort_order')]);
            },
            'lessons.exercises',
        ])->findOrFail($id);

        // Decode JSON fields for lessons
        $course->lessons->each(function ($lesson) {
            if ($lesson->quiz) {
                $lesson->quiz->questions->each(function ($question) {
                    $question->options = is_string($question->options) ? json_decode($question->options, true) : $question->options;
                    $question->correct_answer = is_string($question->correct_answer) ? json_decode($question->correct_answer, true) : $question->correct_answer;
                });
            }
            if ($lesson->exercises) {
                $lesson->exercises->each(function ($exercise) {
                    $exercise->test_cases = is_string($exercise->test_cases) ? json_decode($exercise->test_cases, true) : $exercise->test_cases;
                    $exercise->hints = is_string($exercise->hints) ? json_decode($exercise->hints, true) : $exercise->hints;
                });
            }
        });

        return response()->json($course);
    }

    // ─── Lesson Reorder ───
    public function reorderLessons(Request $request): JsonResponse
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'lessons' => 'required|array',
            'lessons.*.id' => 'required|exists:lessons,id',
            'lessons.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->lessons as $item) {
            Lesson::where('id', $item['id'])
                ->where('course_id', $request->course_id)
                ->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Lessons reordered.']);
    }

    // ─── Clone Course ───
    public function cloneCourse(int $id): JsonResponse
    {
        $original = Course::with('lessons', 'technologies')->findOrFail($id);

        $clone = $original->replicate(['slug', 'featured_image']);
        $clone->title = $original->title . ' (Copy)';
        $clone->slug = Str::slug($clone->title) . '-' . Str::random(6);
        $clone->status = 'draft';
        $clone->published_at = null;
        $clone->lessons_count = 0;
        $clone->students_count = 0;
        $clone->save();

        // Clone technologies
        $clone->technologies()->sync($original->technologies->pluck('id'));

        // Clone lessons
        foreach ($original->lessons()->orderBy('sort_order')->get() as $lesson) {
            $newLesson = $lesson->replicate(['slug']);
            $newLesson->course_id = $clone->id;
            $newLesson->slug = Str::slug($lesson->title) . '-' . Str::random(6);
            $newLesson->save();
        }

        $clone->update(['lessons_count' => $clone->lessons()->count()]);

        return response()->json($clone, 201);
    }

    // ─── Courses CRUD ───
    public function coursesList(Request $request): JsonResponse
    {
        $query = Course::with(['category:id,name', 'instructor:id,name', 'technologies:id,name,slug,color']);

        if ($request->search) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }
        if ($request->status) $query->where('status', $request->status);
        if ($request->level) $query->where('level', $request->level);
        if ($request->category_id) $query->where('category_id', $request->category_id);
        if ($request->language) $query->where('language', $request->language);

        // Security: whitelist sort fields
        $allowedSort = ['created_at', 'title', 'price', 'level', 'lessons_count', 'students_count', 'rating', 'status'];
        $sortField = in_array($request->sort ?? '', $allowedSort) ? $request->sort : 'created_at';
        $sortDir = in_array($request->order ?? '', ['asc', 'desc']) ? $request->order : 'desc';
        $perPage = $request->per_page ?? 20;

        $courses = $query->orderBy($sortField, $sortDir)->paginate($perPage);
        return response()->json($courses);
    }
    public function storeCourse(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'full_description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'level' => 'required|string|in:beginner,intermediate,advanced,expert',
            'language' => 'required|string|size:2',
            'price' => 'required|numeric|min:0',
            'status' => 'sometimes|string|in:draft,published,archived',
            'featured' => 'sometimes|boolean',
            'requirements' => 'sometimes|nullable|array',
            'what_you_will_learn' => 'sometimes|nullable|array',
            'target_audience' => 'sometimes|nullable|array',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['instructor_id'] = $request->user()->id;
        $validated['status'] = $validated['status'] ?? 'draft';

        $course = Course::create($validated);

        if ($request->technologies) {
            $course->technologies()->sync($request->technologies);
        }

        return response()->json($course, 201);
    }

    public function updateCourse(Request $request, int $id): JsonResponse
    {
        $course = Course::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'full_description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'level' => 'sometimes|string|in:beginner,intermediate,advanced,expert',
            'language' => 'sometimes|string|size:2',
            'price' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|string|in:draft,published,archived',
            'featured' => 'sometimes|boolean',
        ]);

        $course->update($validated);

        if ($request->has('technologies')) {
            $course->technologies()->sync($request->technologies);
        }

        return response()->json($course);
    }

    public function deleteCourse(int $id): JsonResponse
    {
        Course::findOrFail($id)->delete();
        return response()->json(['message' => 'Course deleted.']);
    }

    public function publishCourse(int $id): JsonResponse
    {
        $course = Course::findOrFail($id);
        $course->update([
            'status' => 'published',
            'published_at' => now(),
        ]);
        return response()->json(['message' => 'Course published.']);
    }

    // ─── Lessons CRUD ───
    public function storeLesson(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:255',
            'type' => 'required|string|in:video,text,quiz,coding,project',
            'sort_order' => 'sometimes|integer|min:0',
            'is_free' => 'sometimes|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $lesson = Lesson::create($validated);

        $lesson->course()->increment('lessons_count');

        return response()->json($lesson, 201);
    }

    public function updateLesson(Request $request, int $id): JsonResponse
    {
        $lesson = Lesson::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:255',
            'type' => 'sometimes|string|in:video,text,quiz,coding,project',
            'sort_order' => 'sometimes|integer|min:0',
            'is_free' => 'sometimes|boolean',
        ]);

        $lesson->update($validated);
        return response()->json($lesson);
    }

    public function deleteLesson(int $id): JsonResponse
    {
        $lesson = Lesson::findOrFail($id);
        $lesson->course()->decrement('lessons_count');
        $lesson->delete();
        return response()->json(['message' => 'Lesson deleted.']);
    }

    // ─── Subscriptions ───
    public function subscriptions(): JsonResponse
    {
        return response()->json(Subscription::with(['user:id,name,email', 'plan'])->orderBy('created_at', 'desc')->paginate(20));
    }

    public function storePlan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|unique:subscription_plans,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_annual' => 'nullable|numeric|min:0',
            'currency' => 'sometimes|string|size:3',
            'features' => 'nullable|array',
            'max_courses' => 'nullable|integer',
            'max_projects' => 'nullable|integer',
            'priority_support' => 'sometimes|boolean',
            'certificate_access' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        return response()->json(SubscriptionPlan::create($validated), 201);
    }

    public function updatePlan(Request $request, int $id): JsonResponse
    {
        $plan = SubscriptionPlan::findOrFail($id);
        $plan->update($request->all());
        return response()->json($plan);
    }

    public function deletePlan(int $id): JsonResponse
    {
        SubscriptionPlan::findOrFail($id)->update(['is_active' => false]);
        return response()->json(['message' => 'Plan deactivated.']);
    }

    // ─── Finance ───
    public function financeOverview(): JsonResponse
    {
        return response()->json([
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'monthly_revenue' => Payment::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'yearly_revenue' => Payment::where('status', 'completed')
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'active_subscriptions_value' => Subscription::where('status', 'active')
                ->join('subscription_plans', 'subscriptions.plan_id', '=', 'subscription_plans.id')
                ->sum('subscription_plans.price'),
            'total_transactions' => Payment::count(),
        ]);
    }

    public function transactions(): JsonResponse
    {
        return response()->json(
            Payment::with('user:id,name,email')->orderBy('created_at', 'desc')->paginate(20)
        );
    }

    public function financeReport(): JsonResponse
    {
        $monthlyReport = Payment::where('status', 'completed')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count, SUM(amount) as revenue')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json($monthlyReport);
    }

    // ─── Support Tickets ───
    public function tickets(Request $request): JsonResponse
    {
        $query = SupportTicket::with('user:id,name,email');
        if ($request->status) $query->where('status', $request->status);
        if ($request->priority) $query->where('priority', $request->priority);
        return response()->json($query->orderBy('created_at', 'desc')->paginate(20));
    }

    public function updateTicket(Request $request, int $id): JsonResponse
    {
        $ticket = SupportTicket::findOrFail($id);
        $validated = $request->validate([
            'status' => 'sometimes|string|in:open,in_progress,resolved,closed',
            'priority' => 'sometimes|string|in:low,medium,high',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        if ($request->status === 'resolved') $validated['resolved_at'] = now();
        $ticket->update($validated);
        return response()->json($ticket);
    }

    public function replyTicket(Request $request, int $id): JsonResponse
    {
        $request->validate(['message' => 'required|string|max:5000']);
        $ticket = SupportTicket::findOrFail($id);
        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $request->message,
            'is_admin' => true,
        ]);
        $ticket->update(['status' => 'in_progress']);
        return response()->json($message, 201);
    }

    // ─── Blog ───
    public function storeBlogPost(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'featured_image' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            'status' => 'sometimes|string|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['author_id'] = $request->user()->id;
        if ($validated['status'] === 'published') $validated['published_at'] = now();

        return response()->json(BlogPost::create($validated), 201);
    }

    public function updateBlogPost(Request $request, int $id): JsonResponse
    {
        $post = BlogPost::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'excerpt' => 'nullable|string',
            'featured_image' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            'status' => 'sometimes|string|in:draft,published',
        ]);
        if ($validated['status'] ?? null === 'published' && !$post->published_at) {
            $validated['published_at'] = now();
        }
        $post->update($validated);
        return response()->json($post);
    }

    public function deleteBlogPost(int $id): JsonResponse
    {
        BlogPost::findOrFail($id)->delete();
        return response()->json(['message' => 'Blog post deleted.']);
    }

    // ─── Quiz CRUD ───
    public function showQuiz(int $id): JsonResponse
    {
        $quiz = Quiz::with(['questions' => fn ($q) => $q->orderBy('sort_order')])->findOrFail($id);
        return response()->json($quiz);
    }

    public function storeQuiz(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1',
            'passing_score' => 'sometimes|integer|min:0|max:100',
            'attempts_allowed' => 'sometimes|integer|min:1',
        ]);

        $quiz = Quiz::create($validated);
        return response()->json($quiz, 201);
    }

    public function updateQuiz(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1',
            'passing_score' => 'sometimes|integer|min:0|max:100',
            'attempts_allowed' => 'sometimes|integer|min:1',
        ]);

        $quiz->update($validated);
        return response()->json($quiz);
    }

    public function deleteQuiz(int $id): JsonResponse
    {
        Quiz::findOrFail($id)->delete();
        return response()->json(['message' => 'Quiz deleted.']);
    }

    // ─── Quiz Questions CRUD ───
    public function storeQuestion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'question' => 'required|string',
            'type' => 'sometimes|string|in:single,multiple,true_false',
            'options' => 'required|array|min:2',
            'correct_answer' => 'required|array',
            'explanation' => 'nullable|string',
            'score' => 'sometimes|integer|min:1',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        $validated['options'] = json_encode($validated['options']);
        $validated['correct_answer'] = json_encode($validated['correct_answer']);

        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = QuizQuestion::where('quiz_id', $validated['quiz_id'])->max('sort_order') + 1;
        }

        $question = QuizQuestion::create($validated);
        $question->options = json_decode($question->options, true);
        $question->correct_answer = json_decode($question->correct_answer, true);

        return response()->json($question, 201);
    }

    public function updateQuestion(Request $request, int $id): JsonResponse
    {
        $question = QuizQuestion::findOrFail($id);
        $validated = $request->validate([
            'question' => 'sometimes|string',
            'type' => 'sometimes|string|in:single,multiple,true_false',
            'options' => 'sometimes|array|min:2',
            'correct_answer' => 'sometimes|array',
            'explanation' => 'nullable|string',
            'score' => 'sometimes|integer|min:1',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        if (isset($validated['options'])) {
            $validated['options'] = json_encode($validated['options']);
        }
        if (isset($validated['correct_answer'])) {
            $validated['correct_answer'] = json_encode($validated['correct_answer']);
        }

        $question->update($validated);

        $question->options = json_decode($question->options, true);
        $question->correct_answer = json_decode($question->correct_answer, true);

        return response()->json($question);
    }

    public function deleteQuestion(int $id): JsonResponse
    {
        QuizQuestion::findOrFail($id)->delete();
        return response()->json(['message' => 'Question deleted.']);
    }

    public function reorderQuestions(Request $request): JsonResponse
    {
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'questions' => 'required|array',
            'questions.*.id' => 'required|exists:quiz_questions,id',
            'questions.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->questions as $item) {
            QuizQuestion::where('id', $item['id'])
                ->where('quiz_id', $request->quiz_id)
                ->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Questions reordered.']);
    }

    // ─── Coding Exercises CRUD ───
    public function storeExercise(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'initial_code' => 'required|string',
            'solution_code' => 'required|string',
            'test_cases' => 'required|array|min:1',
            'language' => 'required|string|in:php,javascript,python',
            'difficulty' => 'sometimes|string|in:easy,medium,hard',
            'hints' => 'sometimes|array',
        ]);

        $validated['test_cases'] = json_encode($validated['test_cases']);
        if (isset($validated['hints'])) {
            $validated['hints'] = json_encode($validated['hints']);
        }

        $exercise = CodingExercise::create($validated);

        $exercise->test_cases = json_decode($exercise->test_cases, true);
        if ($exercise->hints) $exercise->hints = json_decode($exercise->hints, true);

        return response()->json($exercise, 201);
    }

    public function updateExercise(Request $request, int $id): JsonResponse
    {
        $exercise = CodingExercise::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'initial_code' => 'sometimes|string',
            'solution_code' => 'sometimes|string',
            'test_cases' => 'sometimes|array|min:1',
            'language' => 'sometimes|string|in:php,javascript,python',
            'difficulty' => 'sometimes|string|in:easy,medium,hard',
            'hints' => 'sometimes|array',
        ]);

        if (isset($validated['test_cases'])) {
            $validated['test_cases'] = json_encode($validated['test_cases']);
        }
        if (isset($validated['hints'])) {
            $validated['hints'] = json_encode($validated['hints']);
        }

        $exercise->update($validated);

        $exercise->test_cases = json_decode($exercise->test_cases, true);
        if ($exercise->hints) $exercise->hints = json_decode($exercise->hints, true);

        return response()->json($exercise);
    }

    public function deleteExercise(int $id): JsonResponse
    {
        CodingExercise::findOrFail($id)->delete();
        return response()->json(['message' => 'Exercise deleted.']);
    }

    public function showExercise(int $id): JsonResponse
    {
        $exercise = CodingExercise::findOrFail($id);
        $exercise->test_cases = json_decode($exercise->test_cases, true);
        if ($exercise->hints) $exercise->hints = json_decode($exercise->hints, true);
        return response()->json($exercise);
    }

    // ─── Categories ───
    public function storeCategory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|unique:categories,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'sometimes|integer',
            'is_active' => 'sometimes|boolean',
        ]);
        return response()->json(Category::create($validated), 201);
    }

    public function updateCategory(Request $request, int $id): JsonResponse
    {
        $category = Category::findOrFail($id);
        $category->update($request->all());
        return response()->json($category);
    }

    public function deleteCategory(int $id): JsonResponse
    {
        Category::findOrFail($id)->update(['is_active' => false]);
        return response()->json(['message' => 'Category deactivated.']);
    }
}
