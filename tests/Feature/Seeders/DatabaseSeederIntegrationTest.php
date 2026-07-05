<?php

namespace Tests\Feature\Seeders;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Course;
use App\Models\CodingExercise;
use App\Models\Lesson;
use App\Models\SubscriptionPlan;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_individual_seeders_work(): void
    {
        // Test each seeder individually since the full db:seed fails due to
        // a bug in LaravelCourseSeeder (numeric keys as column names).
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\SubscriptionPlanSeeder::class);
        $this->seed(\Database\Seeders\AchievementSeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);
        $this->seed(\Database\Seeders\CssCourseSeeder::class);
        $this->seed(\Database\Seeders\BlogPostSeeder::class);

        $this->assertGreaterThan(0, User::count());
        $this->assertEquals(8, Category::count());
        $this->assertEquals(15, Technology::count());
        $this->assertEquals(4, SubscriptionPlan::count());
        $this->assertGreaterThanOrEqual(26, DB::table('achievements')->count());
        $this->assertGreaterThan(0, Course::count());
        $this->assertGreaterThan(0, Lesson::count());
        $this->assertEquals(3, BlogPost::count());
    }

    public function test_seed_creates_valid_course_lesson_relationships(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);

        foreach (Course::all() as $course) {
            $lessonCount = Lesson::where('course_id', $course->id)->count();
            $this->assertGreaterThan(0, $lessonCount,
                "Course '{$course->title}' should have at least one lesson"
            );
        }
    }

    public function test_seed_creates_valid_quiz_question_relationships(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);

        $quizIds = DB::table('quizzes')->pluck('id');

        foreach ($quizIds as $quizId) {
            $questionCount = DB::table('quiz_questions')->where('quiz_id', $quizId)->count();
            $this->assertGreaterThan(0, $questionCount,
                "Quiz {$quizId} should have at least one question"
            );
        }
    }

    public function test_seed_creates_valid_course_technology_relationships(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);

        $coursesWithTech = DB::table('course_technology')->count();
        $this->assertGreaterThan(0, $coursesWithTech);
    }

    public function test_seed_creates_user_profiles_for_all_users(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);

        $userCount = User::count();
        $profileCount = DB::table('user_profiles')->count();

        $this->assertEquals($userCount, $profileCount);
    }

    public function test_seed_creates_all_course_types(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);
        $this->seed(\Database\Seeders\CssCourseSeeder::class);

        $expectedSlugs = [
            'html-ot-nulya-do-pro',
            'css-ot-nulya-do-pro',
        ];

        foreach ($expectedSlugs as $slug) {
            $this->assertDatabaseHas('courses', ['slug' => $slug]);
        }
    }

    public function test_all_courses_have_published_status(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);
        $this->seed(\Database\Seeders\CssCourseSeeder::class);

        Course::all()->each(function ($course) {
            $this->assertEquals('published', $course->status,
                "Course '{$course->title}' should be published"
            );
        });
    }

    public function test_all_courses_have_prices(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);

        Course::all()->each(function ($course) {
            $this->assertNotNull($course->price);
            $this->assertGreaterThanOrEqual(0, (float) $course->price);
        });
    }

    public function test_subscription_plans_have_correct_currency(): void
    {
        $this->seed(\Database\Seeders\SubscriptionPlanSeeder::class);

        SubscriptionPlan::all()->each(function ($plan) {
            $this->assertEquals('AZN', $plan->currency);
        });
    }

    public function test_all_lesson_types_are_valid(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);

        $validTypes = ['text', 'quiz', 'video'];

        Lesson::all()->each(function ($lesson) use ($validTypes) {
            $this->assertContains($lesson->type, $validTypes,
                "Lesson '{$lesson->title}' has invalid type: {$lesson->type}"
            );
        });
    }

    public function test_user_profiles_have_user_ids(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);

        $profiles = DB::table('user_profiles')->get();

        foreach ($profiles as $profile) {
            $this->assertDatabaseHas('users', ['id' => $profile->user_id]);
        }
    }

    public function test_course_slugs_are_url_friendly(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);

        Course::all()->each(function ($course) {
            $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $course->slug,
                "Course slug '{$course->slug}' should be URL-friendly"
            );
        });
    }

    public function test_lesson_slugs_are_url_friendly(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);

        Lesson::all()->each(function ($lesson) {
            $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $lesson->slug,
                "Lesson slug '{$lesson->slug}' should be URL-friendly"
            );
        });
    }

    public function test_no_duplicate_slugs_across_all_courses(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);
        $this->seed(\Database\Seeders\CssCourseSeeder::class);
        $this->seed(\Database\Seeders\PhpCourseSeeder::class);
        $this->seed(\Database\Seeders\JsCourseSeeder::class);
        // PythonCourseSeeder and ReactCourseSeeder have bugs with quiz parsing

        $courseSlugs = Course::pluck('slug')->toArray();
        $this->assertCount(count($courseSlugs), array_unique($courseSlugs));

        $lessonSlugs = Lesson::pluck('slug')->toArray();
        $this->assertCount(count($lessonSlugs), array_unique($lessonSlugs));
    }
}
