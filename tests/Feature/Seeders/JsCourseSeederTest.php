<?php

namespace Tests\Feature\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class JsCourseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\JsCourseSeeder::class);
    }

    public function test_creates_js_course(): void
    {
        $course = Course::where('slug', 'js-ot-nulya-do-pro')->first();

        $this->assertNotNull($course);
        $this->assertEquals('JavaScript: От нуля до PRO', $course->title);
        $this->assertEquals('beginner', $course->level);
        $this->assertEquals('0.00', $course->price);
        $this->assertEquals('published', $course->status);
    }

    public function test_js_course_has_lessons(): void
    {
        $course = Course::where('slug', 'js-ot-nulya-do-pro')->first();
        $lessonsCount = Lesson::where('course_id', $course->id)->count();

        $this->assertGreaterThanOrEqual(20, $lessonsCount);
    }

    public function test_js_course_has_quizzes(): void
    {
        $course = Course::where('slug', 'js-ot-nulya-do-pro')->first();
        $quizCount = Lesson::where('course_id', $course->id)->where('type', 'quiz')->count();

        $this->assertGreaterThan(0, $quizCount);
    }

    public function test_js_course_has_javascript_technology(): void
    {
        $course = Course::where('slug', 'js-ot-nulya-do-pro')->first();
        $techSlugs = $course->technologies->pluck('slug')->toArray();

        $this->assertContains('javascript', $techSlugs);
    }

    public function test_js_lessons_have_valid_sort_order(): void
    {
        $course = Course::where('slug', 'js-ot-nulya-do-pro')->first();
        $lessons = Lesson::where('course_id', $course->id)->orderBy('sort_order')->get();

        $sortOrders = $lessons->pluck('sort_order')->toArray();
        $this->assertEquals(range(0, count($sortOrders) - 1), $sortOrders);
    }

    public function test_js_quiz_questions_have_xp_scores(): void
    {
        $course = Course::where('slug', 'js-ot-nulya-do-pro')->first();
        $quizIds = DB::table('quizzes')
            ->whereIn('lesson_id', Lesson::where('course_id', $course->id)->where('type', 'quiz')->pluck('id'))
            ->pluck('id');

        foreach ($quizIds as $quizId) {
            $questions = DB::table('quiz_questions')->where('quiz_id', $quizId)->get();

            foreach ($questions as $q) {
                $this->assertGreaterThan(0, $q->score, "Question should have XP score > 0");
            }
        }
    }
}
