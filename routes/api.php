<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\AdminController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Auth
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/test-accounts', [AuthController::class, 'testAccounts']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

// Courses (public)
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{slug}', [CourseController::class, 'show']);
Route::get('/courses/{slug}/lessons', [CourseController::class, 'lessons']);
Route::get('/courses/{slug}/review', [CourseController::class, 'reviews']);
Route::get('/courses/{slug}/leaderboard', [CourseController::class, 'leaderboard']);

// Lessons (public)
Route::get('/lessons/{slug}', [LessonController::class, 'show']);
Route::get('/lessons/{slug}/exercise', [ExerciseController::class, 'byLesson']);

// Exercises - run is public (just tests code), submit requires auth
Route::post('/exercises/{id}/run', [ExerciseController::class, 'run']);

// Blog (public)
Route::get('/blog/posts', [BlogController::class, 'index']);
Route::get('/blog/posts/{slug}', [BlogController::class, 'show']);

// Quizzes (public read)
Route::get('/quizzes/{id}', [QuizController::class, 'show']);

// Subscription plans (public)
Route::get('/subscriptions/plans', [SubscriptionController::class, 'plans']);

// Categories & Technologies (public)
Route::get('/categories', [CourseController::class, 'categories']);
Route::get('/technologies', [CourseController::class, 'technologies']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::put('/auth/profile', [ProfileController::class, 'update']);
    Route::put('/auth/password', [ProfileController::class, 'changePassword']);

    // User Progress
    Route::post('/courses/{slug}/enroll', [CourseController::class, 'enroll']);
    Route::post('/courses/{slug}/review', [CourseController::class, 'submitReview']);
    Route::get('/courses/{slug}/progress', [CourseController::class, 'progress']);
    Route::get('/my-courses', [CourseController::class, 'myCourses']);

    // Lessons
    Route::post('/lessons/{slug}/progress', [LessonController::class, 'updateProgress']);
    Route::post('/lessons/{slug}/complete', [LessonController::class, 'complete']);

    // Quizzes
    Route::post('/quizzes/{id}/start', [QuizController::class, 'start']);
    Route::post('/quizzes/{id}/submit', [QuizController::class, 'submit']);
    Route::get('/quizzes/{id}/results', [QuizController::class, 'results']);

    // Exercises
    Route::get('/exercises/{id}', [ExerciseController::class, 'show']);
    Route::post('/exercises/{id}/submit', [ExerciseController::class, 'submit']);
    Route::get('/exercises/{id}/solution', [ExerciseController::class, 'solution']);

    // Projects
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/projects/{id}/submit', [ProjectController::class, 'submit']);

    // Subscriptions
    Route::post('/subscriptions/subscribe', [SubscriptionController::class, 'subscribe']);
    Route::post('/subscriptions/upgrade', [SubscriptionController::class, 'upgrade']);
    Route::post('/subscriptions/cancel', [SubscriptionController::class, 'cancel']);
    Route::get('/subscriptions/status', [SubscriptionController::class, 'status']);
    Route::get('/subscriptions/history', [SubscriptionController::class, 'history']);
    Route::post('/subscriptions/test-override', [SubscriptionController::class, 'testOverride']);
    Route::post('/subscriptions/webhook', [SubscriptionController::class, 'webhook']);

    // Payments
    Route::post('/payments/create', [PaymentController::class, 'create']);
    Route::get('/payments/history', [PaymentController::class, 'history']);
    Route::post('/payments/callback', [PaymentController::class, 'callback']);

    // Blog Comments
    Route::post('/blog/posts/{id}/comment', [BlogController::class, 'comment']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);

    // Profile
    Route::get('/profile/achievements', [ProfileController::class, 'achievements']);
    Route::get('/profile/certificates', [ProfileController::class, 'certificates']);
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {

    // Form data (categories, technologies, instructors)
    Route::get('/form-data', [AdminController::class, 'formData']);

    // Image upload
    Route::post('/upload', [AdminController::class, 'uploadImage']);
    Route::delete('/upload', [AdminController::class, 'deleteImage']);

    // Users
    Route::get('/users', [AdminController::class, 'users']);
    Route::get('/users/{id}', [AdminController::class, 'userShow']);
    Route::put('/users/{id}', [AdminController::class, 'userUpdate']);
    Route::post('/users/{id}/ban', [AdminController::class, 'banUser']);
    Route::post('/users/{id}/unban', [AdminController::class, 'unbanUser']);

    // Courses
    Route::get('/courses', [AdminController::class, 'coursesList']);
    Route::post('/courses', [AdminController::class, 'storeCourse']);
    Route::get('/courses/{id}', [AdminController::class, 'courseShow']);
    Route::put('/courses/{id}', [AdminController::class, 'updateCourse']);
    Route::delete('/courses/{id}', [AdminController::class, 'deleteCourse']);
    Route::post('/courses/{id}/publish', [AdminController::class, 'publishCourse']);
    Route::post('/courses/{id}/clone', [AdminController::class, 'cloneCourse']);

    // Lessons
    Route::post('/lessons', [AdminController::class, 'storeLesson']);
    Route::put('/lessons/{id}', [AdminController::class, 'updateLesson']);
    Route::delete('/lessons/{id}', [AdminController::class, 'deleteLesson']);
    Route::post('/lessons/reorder', [AdminController::class, 'reorderLessons']);

    // Quizzes
    Route::get('/quizzes/{id}', [AdminController::class, 'showQuiz']);
    Route::post('/quizzes', [AdminController::class, 'storeQuiz']);
    Route::put('/quizzes/{id}', [AdminController::class, 'updateQuiz']);
    Route::delete('/quizzes/{id}', [AdminController::class, 'deleteQuiz']);

    // Quiz Questions
    Route::post('/questions', [AdminController::class, 'storeQuestion']);
    Route::put('/questions/{id}', [AdminController::class, 'updateQuestion']);
    Route::delete('/questions/{id}', [AdminController::class, 'deleteQuestion']);
    Route::post('/questions/reorder', [AdminController::class, 'reorderQuestions']);

    // Exercises
    Route::get('/exercises/{id}', [AdminController::class, 'showExercise']);
    Route::post('/exercises', [AdminController::class, 'storeExercise']);
    Route::put('/exercises/{id}', [AdminController::class, 'updateExercise']);
    Route::delete('/exercises/{id}', [AdminController::class, 'deleteExercise']);

    // Subscriptions
    Route::get('/subscriptions', [AdminController::class, 'subscriptions']);
    Route::post('/subscriptions/plans', [AdminController::class, 'storePlan']);
    Route::put('/subscriptions/plans/{id}', [AdminController::class, 'updatePlan']);
    Route::delete('/subscriptions/plans/{id}', [AdminController::class, 'deletePlan']);

    // Finance
    Route::get('/finance/overview', [AdminController::class, 'financeOverview']);
    Route::get('/finance/transactions', [AdminController::class, 'transactions']);
    Route::get('/finance/report', [AdminController::class, 'financeReport']);

    // Support Tickets
    Route::get('/tickets', [AdminController::class, 'tickets']);
    Route::put('/tickets/{id}', [AdminController::class, 'updateTicket']);
    Route::post('/tickets/{id}/reply', [AdminController::class, 'replyTicket']);

    // Blog
    Route::post('/blog/posts', [AdminController::class, 'storeBlogPost']);
    Route::put('/blog/posts/{id}', [AdminController::class, 'updateBlogPost']);
    Route::delete('/blog/posts/{id}', [AdminController::class, 'deleteBlogPost']);

    // Categories
    Route::post('/categories', [AdminController::class, 'storeCategory']);
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory']);
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory']);

    // Statistics
    Route::get('/stats', [AdminController::class, 'stats']);
});
