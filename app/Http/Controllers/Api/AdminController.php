<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    // ─── Courses CRUD ───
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
